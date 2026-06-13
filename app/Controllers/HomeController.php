<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    // Home page: list of published posts with search and pagination.
    public function index()
    {
        $postModel = new Post();
        $categoryModel = new Category();

        $page = (int) ($_GET['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $search = isset($_GET['q']) ? trim($_GET['q']) : null;

        $result = $postModel->publishedPaginated($page, POSTS_PER_PAGE, $search);
        $totalPages = ceil($result['total'] / POSTS_PER_PAGE);

        $this->view('posts.index', [
            'title' => 'Latest Posts',
            'posts' => $result['data'],
            'total' => $result['total'],
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'categories' => $categoryModel->allWithPostCounts(),
            'activeCategory' => null,
        ]);
    }

    // Show posts from one category.
    public function category($slug)
    {
        $categoryModel = new Category();
        $category = $categoryModel->findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            $this->view('errors.404', ['title' => 'Not Found']);
            return;
        }

        $postModel = new Post();
        $page = (int) ($_GET['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $search = isset($_GET['q']) ? trim($_GET['q']) : null;

        $result = $postModel->publishedPaginated($page, POSTS_PER_PAGE, $search, $category['id']);
        $totalPages = ceil($result['total'] / POSTS_PER_PAGE);

        $this->view('posts.index', [
            'title' => 'Category: ' . $category['name'],
            'posts' => $result['data'],
            'total' => $result['total'],
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'categories' => $categoryModel->allWithPostCounts(),
            'activeCategory' => $category,
        ]);
    }
}
