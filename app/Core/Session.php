<?php

namespace App\Core;

// Helper for sessions: flash messages and old form input.
class Session
{
    public static function start()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function forget($key)
    {
        unset($_SESSION[$key]);
    }

    // Flash message: set if a value is given, otherwise read and remove it.
    public static function flash($key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['flash'][$key] = $value;
            return null;
        }
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }

    // Save submitted input so we can refill the form after an error.
    public static function setOld($data)
    {
        unset($data['password'], $data['password_confirm'], $data['_csrf']);
        $_SESSION['old'] = $data;
    }

    public static function old($key, $default = '')
    {
        return $_SESSION['old'][$key] ?? $default;
    }

    public static function clearOld()
    {
        unset($_SESSION['old']);
    }
}
