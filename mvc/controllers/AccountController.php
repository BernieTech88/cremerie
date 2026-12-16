<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\Province;
use App\Models\City;
use App\Models\Order;
use App\Providers\View;
use App\Providers\Validator;

class AccountController
{
    /**
     * GET /account
     * Affiche le tableau de bord du client.
     */
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $user = new User();
        $profile = new CustomerProfile();

        $userData = $user->selectId((int) $_SESSION['user_id']);
        $profileData = $profile->findByUserId((int) $_SESSION['user_id']);

        return View::render('account/index', [
            'title'   => 'Mon compte',
            'user'    => $userData,
            'profile' => $profileData ?: []
        ]);
    }

    /**
     * GET /account/edit
     * Affiche le formulaire de modification du profil.
     */
    public function edit()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $userId = (int) $_SESSION['user_id'];

        $user = new User();
        $profileModel = new CustomerProfile();
        $province = new Province();
        $city = new City();

        $userData = $user->selectId($userId);
        $profileData = $profileModel->findByUserId($userId);

        if (!$profileData) {
            $profileData = [];
        }

        $cities = [];
        if (!empty($profileData['province_id'])) {
            $cities = $city->getByProvince((int) $profileData['province_id']);
        }

        return View::render('account/edit', [
            'title'     => 'Modifier mon profil',
            'user'      => $userData,
            'profile'   => $profileData,
            'provinces' => $province->select('name'),
            'cities'    => $cities
        ]);
    }

    /**
     * POST /account/edit
     * Traite la mise à jour du profil.
     */
    public function update(array $data)
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $userId = (int) $_SESSION['user_id'];
        $validator = new Validator();

        $validator->field('first_name', $data['first_name'] ?? '')
            ->required()
            ->max(100);

        $validator->field('last_name', $data['last_name'] ?? '')
            ->required()
            ->max(100);

        $validator->field('email', $data['email'] ?? '')
            ->required()
            ->email();

        $errors = $validator->getErrors() ?? [];

        // Mot de passe facultatif
        $password = $data['password'] ?? '';
        $passwordConfirm = $data['password_confirm'] ?? '';

        if ($password !== '') {
            $validator->field('password', $password)
                ->required()
                ->min(8)
                ->max(50);

            $validator->field('password_confirm', $passwordConfirm)
                ->required();

            if ($password !== $passwordConfirm) {
                $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
            }

            $errors = array_merge($errors, $validator->getErrors() ?? []);
        }

        // ✅ Vérification de l'unicité de l'email
        // User::unique() retourne l'utilisateur existant ou false
        $user = new User();
        $existing = $user->unique('email', $data['email']);

        if ($existing && (int) $existing['id'] !== $userId) {
            $errors['email'] = 'Ce courriel est déjà utilisé par un autre compte.';
        }

        if (!empty($errors)) {
            $profileModel = new CustomerProfile();
            $province = new Province();
            $city = new City();

            $profileData = $profileModel->findByUserId($userId);
            $cities = !empty($data['province_id'])
                ? $city->getByProvince((int) $data['province_id'])
                : [];

            return View::render('account/edit', [
                'title'     => 'Modifier mon profil',
                'errors'    => $errors,
                'user'      => array_merge($user->selectId($userId), $data),
                'profile'   => array_merge($profileData ?: [], $data),
                'provinces' => $province->select('name'),
                'cities'    => $cities
            ]);
        }

        // 1. Mise à jour de la table users
        $userUpdate = [
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email']
        ];

        if ($password !== '') {
            $userUpdate['password_hash'] = $user->hashPassword($password);
        }

        $user->update($userUpdate, $userId);

        // 2. Mise à jour de la table customer_profiles
        $profile = new CustomerProfile();
        $profile->update([
            'phone'       => $data['phone'] ?? '',
            'address'     => $data['address'] ?? '',
            'province_id' => $data['province_id'] ?? null,
            'city_id'     => $data['city_id'] ?? null,
            'postal_code' => $data['postal_code'] ?? ''
        ], $userId);

        // 3. Mise à jour du prénom en session
        $_SESSION['first_name'] = $data['first_name'];

        return View::redirect('account');
    }

    /**
     * GET /account/orders
     * Affiche les commandes du client.
     */
    public function orders()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $order = new Order();
        $orders = $order->getByUser((int) $_SESSION['user_id']);

        return View::render('account/orders', [
            'title'  => 'Mes commandes',
            'orders' => $orders
        ]);
    }

    /**
     * GET /account/order/show
     * Affiche le détail d'une commande.
     */
    public function orderShow(array $data)
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return View::redirect('account/orders');
        }

        $order = new Order();
        $orderData = $order->findByIdAndUser($id, (int) $_SESSION['user_id']);

        if (!$orderData) {
            return View::redirect('account/orders');
        }

        return View::render('account/order-show', [
            'title' => 'Commande #' . $id,
            'order' => $orderData,
            'items' => $order->getItems($id)
        ]);
    }
}