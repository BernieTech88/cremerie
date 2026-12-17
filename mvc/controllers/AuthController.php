<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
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
        return View::render('auth/login', [
            'extra_css' => ['auth.css']
        ]);
    }

    /**
     * Affiche le formulaire d'inscription.
     */
    public function register()
    {
        return View::render('auth/register', [
            'extra_css' => ['auth.css']
        ]);
    }

    /**
     * Traite la soumission du formulaire d'inscription.
     */
    public function store(array $data)
    {
        $validator = new Validator();
        $role = $data['role'] ?? '';
        $errors = []; // ✅ Initialisation pour éviter les bugs

        if (!in_array($role, ['client', 'owner'], true)) {
            return View::render('auth/register', [
                'extra_css' => ['auth.css'],
                'errors' => [
                    'role' => 'Veuillez choisir un type de compte autorisé.'
                ],
                'old' => $data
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

        if ($data['password'] != $data['password_confirm']) {

            $errors['password_confirm'] =
                'Les mots de passe ne correspondent pas.';

            return View::render(
                'auth/register',
                [
                    'extra_css' => ['auth.css'],
                    'errors' => $errors,
                    'old' => $data
                ]
            );
        }

        if ($validator->isSuccess()) {

            $user = new User();

            if ($user->unique('email', $data['email'])) {

                $errors['email'] =
                    'Ce courriel est déjà utilisé.';

                return View::render(
                    'auth/register',
                    [
                        'extra_css' => ['auth.css'],
                        'errors' => $errors,
                        'old' => $data
                    ]
                );
            }

            $insertData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password_hash' => $user->hashPassword($data['password']),
                'role' => $role
            ];

            // ✅ 1. On insère l'utilisateur et on récupère son ID
            $userId = $user->insert($insertData);

            // ✅ 2. On crée le profil vide associé au client
            $profile = new CustomerProfile();
            $profile->insert(['user_id' => $userId]);

            return View::redirect('login');
        }

        $errors = $validator->getErrors();

        return View::render(
            'auth/register',
            [
                'extra_css' => ['auth.css'],
                'errors' => $errors,
                'old' => $data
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

                // ✅ Redirection automatique vers le profil
                return View::redirect('account');
            }

            $errors['message'] = 'Courriel ou mot de passe invalide';

            // ✅ SUPPRESSION de 'user' => $data pour vider les champs
            return View::render(
                'auth/login',
                [
                    'extra_css' => ['auth.css'],
                    'errors' => $errors
                ]
            );
        }

        $errors = $validator->getErrors();

        // ✅ SUPPRESSION de 'user' => $data pour vider les champs
        return View::render(
            'auth/login',
            [
                'extra_css' => ['auth.css'],
                'errors' => $errors
            ]
        );
    }

    /**
     * Déconnecte l'utilisateur courant.
     */
    public function logout()
    {
        // Détruit les variables de session
        session_unset();
        // Détruit la session
        session_destroy();

        // Redirection vers la page d'accueil (qui est maintenant la liste des crèmeries)
        return View::redirect('');
    }
}