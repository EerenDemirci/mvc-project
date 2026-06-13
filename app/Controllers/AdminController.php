<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        // All admin pages require an admin user.
        $this->requireAdmin();
    }

    public function dashboard()
    {
        $this->view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'userCount' => (new User())->count(),
            'postCount' => (new Post())->count(),
            'categoryCount' => (new Category())->count(),
            'commentCount' => (new Comment())->count(),
        ], 'admin');
    }

    public function posts()
    {
        $this->view('admin.posts', [
            'title' => 'Manage Posts',
            'posts' => (new Post())->allForAdmin(),
        ], 'admin');
    }

    public function users()
    {
        $this->view('admin.users', [
            'title' => 'Manage Users',
            'users' => (new User())->all(),
        ], 'admin');
    }
}
