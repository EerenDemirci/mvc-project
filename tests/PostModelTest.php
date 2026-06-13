<?php

namespace Tests;

use App\Models\Post;
use App\Models\User;

class PostModelTest extends DatabaseTestCase
{
    private int $userId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userId = (new User())->create([
            'username' => 'author',
            'email'    => 'author@example.com',
            'password' => 'pw123456',
        ]);
    }

    private function makePost(Post $model, string $title, string $status, string $content = 'Some long enough content.'): int
    {
        return $model->create([
            'title'       => $title,
            'slug'        => slugify($title),
            'content'     => $content,
            'excerpt'     => null,
            'category_id' => null,
            'user_id'     => $this->userId,
            'status'      => $status,
        ]);
    }

    public function test_published_paginated_returns_only_published_posts(): void
    {
        $model = new Post();
        $this->makePost($model, 'Published One', 'published');
        $this->makePost($model, 'Published Two', 'published');
        $this->makePost($model, 'Secret Draft', 'draft');

        $result = $model->publishedPaginated(1, 10);

        $this->assertSame(2, $result['total']);
        $this->assertCount(2, $result['data']);
        foreach ($result['data'] as $post) {
            $this->assertSame('published', $post['status']);
        }
    }

    public function test_pagination_limits_results_per_page(): void
    {
        $model = new Post();
        for ($i = 1; $i <= 12; $i++) {
            $this->makePost($model, "Post number {$i}", 'published');
        }

        $page1 = $model->publishedPaginated(1, 10);
        $page2 = $model->publishedPaginated(2, 10);

        $this->assertSame(12, $page1['total']);
        $this->assertCount(10, $page1['data']);
        $this->assertCount(2, $page2['data']);
    }

    public function test_search_filters_by_title_content_or_author(): void
    {
        $model = new Post();
        $this->makePost($model, 'Cooking with garlic', 'published', 'A tasty recipe.');
        $this->makePost($model, 'PHP routing basics', 'published', 'How routers work.');

        $byTitle   = $model->publishedPaginated(1, 10, 'garlic');
        $byContent = $model->publishedPaginated(1, 10, 'routers');
        $byAuthor  = $model->publishedPaginated(1, 10, 'author');

        $this->assertSame(1, $byTitle['total']);
        $this->assertSame('Cooking with garlic', $byTitle['data'][0]['title']);
        $this->assertSame(1, $byContent['total']);
        $this->assertSame(2, $byAuthor['total']); // both posts share the author
    }

    public function test_find_by_slug_respects_published_only_flag(): void
    {
        $model = new Post();
        $this->makePost($model, 'Hidden Draft', 'draft');

        $this->assertNull($model->findBySlug('hidden-draft'));               // published only
        $this->assertNotNull($model->findBySlug('hidden-draft', false));    // include drafts
    }
}
