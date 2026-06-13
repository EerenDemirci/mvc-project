<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected $table = 'users';

    // Find a user by username or email (for login).
    public function findByLogin($login)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$login, $login]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function usernameExists($username)
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return (bool) $stmt->fetch();
    }

    public function emailExists($email)
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    // Create a user (the password is hashed here).
    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'] ?? 'user',
        ]);
        return $this->db->lastInsertId();
    }

    public function updatePassword($id, $newPassword)
    {
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    }

    public function verifyPassword($user, $password)
    {
        return $user && password_verify($password, $user['password']);
    }
}
