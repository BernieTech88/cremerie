<?php

namespace App\Models;

/**
 * Modèle représentant les utilisateurs
 * enregistrés dans la base de données.
 */
class User extends CRUD
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'role'
    ];

    public function hashPassword(string $password, int $cost = 10): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => $cost]);
    }

    public function checkUser(string $email, string $password): bool
    {
        $user = $this->unique('email', $email);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id']    = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name']  = $user['last_name'];
            $_SESSION['email']      = $user['email'];
            $_SESSION['role']       = $user['role'];

            return true;
        }

        return false;
    }
}