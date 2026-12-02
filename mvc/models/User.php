<?php

namespace App\Models;

/**
 * Modèle représentant les utilisateurs
 * enregistrés dans la base de données.
 */
class User extends CRUD
{
    /**
     * Nom de la table associée au modèle.
     */
    protected $table = 'users';

    /**
     * Clé primaire de la table.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés lors des insertions
     * et des mises à jour.
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'role'
    ];

    /**
     * Génère une version hachée du mot de passe.
     */
    public function hashPassword(
        string $password,
        int $cost = 10
    ): string {

        $options = [
            'cost' => $cost
        ];

        return password_hash(
            $password,
            PASSWORD_BCRYPT,
            $options
        );
    }

    /**
     * Vérifie les informations de connexion.
     */
    public function checkUser(
        string $email,
        string $password
    ): bool {

        $user = $this->unique(
            'email',
            $email
        );

        if ($user) {

            if (
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] =
                    $user['id'];

                $_SESSION['first_name'] =
                    $user['first_name'];

                $_SESSION['last_name'] =
                    $user['last_name'];

                $_SESSION['email'] =
                    $user['email'];

                $_SESSION['role'] =
                    $user['role'];

                return true;
            }
        }

        return false;
    }
}