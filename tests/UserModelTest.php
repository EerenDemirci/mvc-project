<?php

namespace Tests;

use App\Models\User;

class UserModelTest extends DatabaseTestCase
{
    public function test_create_hashes_password_and_persists_user(): void
    {
        $model = new User();

        $id = $model->create([
            'username' => 'alice',
            'email'    => 'alice@example.com',
            'password' => 'secret123',
            'role'     => 'user',
        ]);

        $this->assertGreaterThan(0, $id);

        $user = $model->find($id);
        $this->assertNotNull($user);
        $this->assertSame('alice', $user['username']);

        // The stored password must be a hash, not the plaintext.
        $this->assertNotSame('secret123', $user['password']);
        $this->assertTrue(password_verify('secret123', $user['password']));
    }

    public function test_verify_password_accepts_correct_and_rejects_wrong(): void
    {
        $model = new User();
        $model->create([
            'username' => 'bob',
            'email'    => 'bob@example.com',
            'password' => 'correct-horse',
        ]);

        $user = $model->findByLogin('bob');

        $this->assertTrue($model->verifyPassword($user, 'correct-horse'));
        $this->assertFalse($model->verifyPassword($user, 'wrong-password'));
    }

    public function test_find_by_login_matches_username_or_email(): void
    {
        $model = new User();
        $model->create([
            'username' => 'carol',
            'email'    => 'carol@example.com',
            'password' => 'pw123456',
        ]);

        $byUsername = $model->findByLogin('carol');
        $byEmail    = $model->findByLogin('carol@example.com');

        $this->assertNotNull($byUsername);
        $this->assertNotNull($byEmail);
        $this->assertSame($byUsername['id'], $byEmail['id']);
        $this->assertNull($model->findByLogin('nobody'));
    }

    public function test_username_and_email_existence_checks(): void
    {
        $model = new User();
        $model->create([
            'username' => 'dave',
            'email'    => 'dave@example.com',
            'password' => 'pw123456',
        ]);

        $this->assertTrue($model->usernameExists('dave'));
        $this->assertFalse($model->usernameExists('eve'));
        $this->assertTrue($model->emailExists('dave@example.com'));
        $this->assertFalse($model->emailExists('eve@example.com'));
    }
}
