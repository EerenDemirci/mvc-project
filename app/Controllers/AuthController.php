<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        $this->view('auth.register', ['title' => 'Register'], 'auth');
    }

    public function register()
    {
        $this->verifyCsrf();

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $userModel = new User();
        $errors = [];

        if ($username === '') {
            $errors[] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters.';
        } elseif ($userModel->usernameExists($username)) {
            $errors[] = 'That username is already taken.';
        }

        if ($email === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        } elseif ($userModel->emailExists($email)) {
            $errors[] = 'That email is already registered.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        } elseif ($password !== $passwordConfirm) {
            $errors[] = 'Passwords do not match.';
        }

        if ($errors) {
            Session::setOld(['username' => $username, 'email' => $email]);
            Session::flash('errors', $errors);
            $this->redirect('/register');
        }

        $userModel->create([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => 'user',
        ]);

        Session::flash('success', 'Account created! You can now log in.');
        $this->redirect('/login');
    }

    public function showLogin()
    {
        $this->view('auth.login', ['title' => 'Login'], 'auth');
    }

    public function login()
    {
        $this->verifyCsrf();

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            Session::setOld(['login' => $login]);
            Session::flash('error', 'Please enter your username/email and password.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByLogin($login);

        if (!$user || !$userModel->verifyPassword($user, $password)) {
            Session::setOld(['login' => $login]);
            Session::flash('error', 'Invalid credentials. Please try again.');
            $this->redirect('/login');
        }

        Auth::login($user);
        Session::flash('success', 'Welcome back, ' . $user['username'] . '!');
        $this->redirect('/');
    }

    public function logout()
    {
        $this->verifyCsrf();
        Auth::logout();
        Session::flash('success', 'You have been logged out.');
        $this->redirect('/');
    }
}
