<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Post;
use App\Models\User;

class ProfileController extends Controller
{
    // Profile page: account info, own posts, change-password form.
    public function show()
    {
        $this->requireLogin();
        $posts = (new Post())->byUser(Auth::id());
        $this->view('profile.show', ['title' => 'My Profile', 'posts' => $posts]);
    }

    public function updatePassword()
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $current = $_POST['current_password'] ?? '';
        $new = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $userModel = new User();
        $user = $userModel->find(Auth::id());

        $errors = [];
        if (!$userModel->verifyPassword($user, $current)) {
            $errors[] = 'Your current password is incorrect.';
        }
        if (strlen($new) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $errors[] = 'New passwords do not match.';
        }

        if ($errors) {
            Session::flash('errors', $errors);
            $this->redirect('/profile');
        }

        $userModel->updatePassword(Auth::id(), $new);
        Session::flash('success', 'Password changed successfully.');
        $this->redirect('/profile');
    }
}
