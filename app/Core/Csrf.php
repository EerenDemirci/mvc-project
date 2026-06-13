<?php

namespace App\Core;

// Simple CSRF token: one token per session, checked on every POST form.
class Csrf
{
    public static function token()
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function check()
    {
        $token = $_POST['_csrf'] ?? '';
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            Session::flash('error', 'Invalid form token. Please try again.');
            $back = $_SERVER['HTTP_REFERER'] ?? url('/');
            header('Location: ' . $back);
            exit;
        }
    }
}
