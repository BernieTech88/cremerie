<?php
require_once 'vendor/autoload.php';
require_once 'config.php';

use App\Models\User;

$userModel = new User();

$email = 'admin@cone-fraise.ca';
$password = '123456';

// Vérifier si l'admin existe déjà
if ($userModel->unique('email', $email)) {
    die("L'administrateur existe déjà avec cet email.");
}

// 1. Créer l'utilisateur
$userId = $userModel->insert([
    'first_name'    => 'Super',
    'last_name'     => 'Admin',
    'email'         => $email,
    'password_hash' => $userModel->hashPassword($password),
    'role'          => 'admin'
]);

// 2. Créer son profil
if ($userId) {
    $profileModel = new \App\Models\CustomerProfile();
    $profileModel->insert(['user_id' => $userId]);

    echo " Administrateur créé avec succès !<br>";
    echo "Email : " . $email . "<br>";
    echo "Mot de passe : " . $password . "<br>";

} else {
    echo " Erreur lors de la création.";
}