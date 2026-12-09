<?php

namespace App\Controllers;

use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

/**
 * Contrôleur responsable de l'authentification des utilisateurs.
 *
 * Permet :
 * - l'inscription;
 * - la connexion;
 * - l'ouverture de session;
 * - la déconnexion.
 */
class AuthController
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function login()
    {
        return View::render('auth/login');
    }

    /**
     * Affiche le formulaire d'inscription.
     */
    public function register()
    {
        return View::render('auth/register');
    }

    /**
     * Traite la soumission du formulaire d'inscription.
     */
    public function store(array $data)
    {
        $validator = new Validator();
                $role = $data['role'] ?? '';

        if (!in_array($role, ['client', 'owner'], true)) {
            return View::render('auth/register', [
                'errors' => [
                    'role' => 'Veuillez choisir un type de compte autorisé.'
                ],
                'user' => $data
            ]);
        }
        $validator->field('first_name', $data['first_name'])
            ->required()
            ->max(100);

        $validator->field('last_name', $data['last_name'])
            ->required()
            ->max(100);

        $validator->field('email', $data['email'])
            ->required()
            ->email();

        $validator->field('password', $data['password'])
            ->required()
            ->min(6)
            ->max(20);

        $validator->field(
            'password_confirm',
            $data['password_confirm']
        )->required();

        if (
            $data['password']
            !=
            $data['password_confirm']
        ) {

            $errors['password_confirm'] =
                'Les mots de passe ne correspondent pas.';

            return View::render(
                'auth/register',
                [
                    'errors' => $errors,
                    'user' => $data
                ]
            );
        }

        if ($validator->isSuccess()) {

            $user = new User();

            if (
                $user->unique(
                    'email',
                    $data['email']
                )
            ) {

                $errors['email'] =
                    'Ce courriel est déjà utilisé.';

                return View::render(
                    'auth/register',
                    [
                        'errors' => $errors,
                        'user' => $data
                    ]
                );
            }

            $insertData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password_hash' => $user->hashPassword(
                    $data['password']
                ),
                'role' => $role
            ];

            $user->insert($insertData);

            return View::redirect('login');
        }

        $errors = $validator->getErrors();

        return View::render(
            'auth/register',
            [
                'errors' => $errors,
                'user' => $data
            ]
        );
    }

    /**
     * Traite la soumission du formulaire de connexion.
     */
    public function authenticate(array $data)
    {
        $validator = new Validator();

        $validator->field('email', $data['email'])
            ->required()
            ->email();

        $validator->field('password', $data['password'])
            ->required()
            ->min(6)
            ->max(20);

        if ($validator->isSuccess()) {

            $user = new User();

            $isConnected = $user->checkUser(
                $data['email'],
                $data['password']
            );

            if ($isConnected) {

                return View::redirect('home');
            }

            $errors['message'] =
                'Courriel ou mot de passe invalide';

            return View::render(
                'auth/login',
                [
                    'errors' => $errors,
                    'user' => $data
                ]
            );
        }

        $errors = $validator->getErrors();

        return View::render(
            'auth/login',
            [
                'errors' => $errors,
                'user' => $data
            ]
        );
    }

    /**
     * Déconnecte l'utilisateur courant.
     */
    public function logout()
    {
        // detruit lrd variables de session
        session_unset();
       //detruit la session
        session_destroy();

        return View::redirect('login');
    }
}