<?php

namespace App\Controllers;

use App\Providers\View;

/**
 * Contrôleur responsable de la page d'accueil.
 *
 * Transmet à la vue les informations de session
 * nécessaires pour personnaliser l'affichage.
 */
class HomeController
{
    /**
     * Affiche la page d'accueil.
     */
    public function index()
    {
        return View::render(
            'home/index',
            [
                'isConnected' => isset($_SESSION['user_id']),
                'first_name' => $_SESSION['first_name'] ?? null,
                'last_name' => $_SESSION['last_name'] ?? null,
                'role' => $_SESSION['role'] ?? null
            ]
        );
    }
}