<?php

namespace App\Core;

// Route guards: requireLogin() and requireAdmin().
class Middleware
{
    public static function requireLogin()
    {
        if (!Auth::check()) {
            Session::flash('error', 'Please log in to continue.');
            header('Location: ' . url('/login'));
            exit;
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();
        if (!Auth::isAdmin()) {
            Session::flash('error', 'You do not have permission to view that page.');
            header('Location: ' . url('/'));
            exit;
        }
    }

    // Stop logged-in users from opening the login/register pages.
    public static function guestOnly()
    {
        if (Auth::check()) {
            header('Location: ' . url('/'));
            exit;
        }
    }
}
