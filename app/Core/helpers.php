<?php
// Small helper functions used in controllers and views.

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;

// Build a URL from a path.
function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// Escape text so it is safe to print in HTML (XSS protection).
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Get old form input after a validation error (already escaped).
function old($key, $default = '')
{
    return e(Session::old($key, $default));
}

function csrf_token()
{
    return Csrf::token();
}

// Hidden CSRF input for forms.
function csrf_field()
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function auth_check()
{
    return Auth::check();
}

function auth_user()
{
    return Auth::user();
}

function auth_id()
{
    return Auth::id();
}

function auth_is_admin()
{
    return Auth::isAdmin();
}

// Read and remove a flash message.
function flash($key)
{
    return Session::flash($key);
}

// Make a URL-friendly slug from a title.
function slugify($text)
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text === '' ? 'post' : $text;
}

function format_date($date)
{
    if (!$date) {
        return '';
    }
    return date('M j, Y', strtotime($date));
}

// Shorten text for previews.
function excerpt($text, $length = 160)
{
    $text = trim(strip_tags($text));
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}
