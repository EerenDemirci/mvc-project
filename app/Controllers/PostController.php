<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;

class PostController extends Controller
{
    // Public post page with comments.
    public function show($slug)
    {
        $postModel = new Post();
        $post = $postModel->findBySlug($slug, false);

        // Only the author or an admin may see a draft.
        $canSeeDraft = $post && (Auth::isAdmin() || (Auth::check() && $post['user_id'] == Auth::id()));

        if (!$post || ($post['status'] !== 'published' && !$canSeeDraft)) {
            http_response_code(404);
            $this->view('errors.404', ['title' => 'Not Found']);
            return;
        }

        $comments = (new Comment())->forPost($post['id']);

        $this->view('posts.show', [
            'title' => $post['title'],
            'post' => $post,
            'comments' => $comments,
        ]);
    }

    // List the logged-in user's own posts.
    public function mine()
    {
        $this->requireLogin();
        $posts = (new Post())->byUser(Auth::id());
        $this->view('posts.mine', ['title' => 'My Posts', 'posts' => $posts]);
    }

    public function create()
    {
        $this->requireLogin();
        $this->view('posts.create', [
            'title' => 'New Post',
            'categories' => (new Category())->all(),
        ]);
    }

    public function store()
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data = $this->getPostInput();
        $errors = $this->validatePost($data);

        if ($errors) {
            Session::setOld($data);
            Session::flash('errors', $errors);
            $this->redirect('/posts/create');
        }

        $postModel = new Post();
        $data['slug'] = $this->makeUniqueSlug($postModel, slugify($data['title']));
        $data['user_id'] = Auth::id();
        $postModel->create($data);

        Session::flash('success', 'Post created successfully.');
        $this->redirect('/my-posts');
    }

    public function edit($id)
    {
        $this->requireLogin();
        $postModel = new Post();
        $post = $postModel->find($id);

        if (!$post) {
            http_response_code(404);
            $this->view('errors.404', ['title' => 'Not Found']);
            return;
        }
        $this->checkOwner($post);

        $this->view('posts.edit', [
            'title' => 'Edit Post',
            'post' => $post,
            'categories' => (new Category())->all(),
        ]);
    }

    public function update($id)
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $postModel = new Post();
        $post = $postModel->find($id);

        if (!$post) {
            http_response_code(404);
            $this->view('errors.404', ['title' => 'Not Found']);
            return;
        }
        $this->checkOwner($post);

        $data = $this->getPostInput();
        $errors = $this->validatePost($data);

        if ($errors) {
            Session::setOld($data);
            Session::flash('errors', $errors);
            $this->redirect('/posts/' . $id . '/edit');
        }

        // Keep the old slug unless the title changed.
        $data['slug'] = $post['slug'];
        if ($data['title'] !== $post['title']) {
            $data['slug'] = $this->makeUniqueSlug($postModel, slugify($data['title']), $post['id']);
        }

        $postModel->update($post['id'], $data);

        Session::flash('success', 'Post updated successfully.');
        $this->redirect('/my-posts');
    }

    public function destroy($id)
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $postModel = new Post();
        $post = $postModel->find($id);

        if ($post) {
            $this->checkOwner($post);
            $postModel->delete($post['id']);
            Session::flash('success', 'Post deleted.');
        }
        $this->back();
    }

    // --- small helpers ---

    private function getPostInput()
    {
        $categoryId = $_POST['category_id'] ?? '';
        return [
            'title' => trim($_POST['title'] ?? ''),
            'content' => trim($_POST['content'] ?? ''),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'category_id' => $categoryId !== '' ? (int) $categoryId : null,
            'status' => ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
        ];
    }

    private function validatePost($data)
    {
        $errors = [];
        if ($data['title'] === '') {
            $errors[] = 'Title is required.';
        } elseif (strlen($data['title']) > 255) {
            $errors[] = 'Title is too long.';
        }
        if (strlen($data['content']) < 10) {
            $errors[] = 'Content must be at least 10 characters.';
        }
        return $errors;
    }

    private function makeUniqueSlug($postModel, $base, $ignoreId = null)
    {
        $slug = $base;
        $i = 2;
        while ($postModel->slugExists($slug, $ignoreId)) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    // Make sure the current user owns the post (or is admin).
    private function checkOwner($post)
    {
        if (!Auth::isAdmin() && $post['user_id'] != Auth::id()) {
            Session::flash('error', 'You can only manage your own posts.');
            $this->redirect('/my-posts');
        }
    }
}
