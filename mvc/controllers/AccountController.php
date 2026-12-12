<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\City;
use App\Models\Province;
use App\Models\Order;
use App\Providers\View;
use App\Providers\Validator;

/**
 * Contrôleur responsable de la gestion du compte client.
 *
 * Routes :
 * - GET  /account              → index
 * - GET  /account/edit         → edit
 * - POST /account/edit         → update
 * - GET  /account/orders       → orders
 * - GET  /account/order/show   → orderShow (?id=5)
 */
class AccountController
{
    /**
     * GET /account
     */
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $userId = (int) $_SESSION['user_id'];

        $userModel    = new User();
        $profileModel = new CustomerProfile();

        $user    = $userModel->selectId($userId);
        $profile = $profileModel->findByUserId($userId);

        return View::render('account/index', [
            'title'       => 'Mon compte',
            'isConnected' => true,
            'first_name'  => $_SESSION['first_name'] ?? null,
            'last_name'   => $_SESSION['last_name'] ?? null,
            'role'        => $_SESSION['role'] ?? null,
            'user'        => $user,
            'profile'     => $profile,
        ]);
    }

    /**
     * GET /account/edit
     */
    public function edit()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }
        if (empty($_SESSION['profile_csrf_token'])) {
            $_SESSION['profile_csrf_token'] = bin2hex(random_bytes(32));
}
        $userId = (int) $_SESSION['user_id'];

        $userModel     = new User();
        $profileModel  = new CustomerProfile();
        $provinceModel = new Province();
        $cityModel     = new City();

        $user    = $userModel->selectId($userId);
        $profile = $profileModel->findByUserId($userId);

        $currentProvinceId = null;
        if (!empty($profile['city_id'])) {
            $city = $cityModel->selectId((int) $profile['city_id']);
            if ($city) {
                $currentProvinceId = (int) $city['province_id'];
            }
        }

        return View::render('account/edit', [
            'title'             => 'Modifier mon profil',
            'isConnected'       => true,
            'first_name'        => $_SESSION['first_name'] ?? null,
            'last_name'         => $_SESSION['last_name'] ?? null,
            'role'              => $_SESSION['role'] ?? null,
            'user'              => $user,
            'profile'           => $profile,
            'provinces'         => $provinceModel->select('name', 'ASC'),
            'cities'            => $cityModel->select('name', 'ASC'),
            'currentProvinceId' => $currentProvinceId,
        ]);
    }

    /**
     * POST /account/edit
     */
    public function update(array $data = [])
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }
        $token = $data['csrf_token'] ?? null;
        $sessionToken = $_SESSION['profile_csrf_token'] ?? null;

        if (
            !is_string($token)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $token)
        ) {
            http_response_code(403);
            echo 'Session du formulaire invalide. Rechargez la page.';
            return;
        }

        $userId = (int) $_SESSION['user_id'];
                // Normaliser uniquement les champs modifiables du profil.
        $fields = [
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
            'postal_code',
            'birth_date',
            'city_id',
        ];

        foreach ($fields as $field) {
            $value = $data[$field] ?? '';
            $data[$field] = is_string($value) ? trim($value) : '';
        }

        $validator = new Validator();

        $validator->field('first_name', $data['first_name'])
            ->required()->max(100);

        $validator->field('last_name', $data['last_name'])
            ->required()->max(100);

        $validator->field('email', $data['email'])
            ->required()->max(255)->email();

        $validator->field('phone', $data['phone'])->max(20);
        $validator->field('address', $data['address'])->max(255);
        $validator->field('postal_code', $data['postal_code'])->max(20);
                $errors = $validator->getErrors() ?? [];
                        $messages = [
            'first_name' => 'Le prénom est obligatoire et doit contenir au maximum 100 caractères.',
            'last_name' => 'Le nom est obligatoire et doit contenir au maximum 100 caractères.',
            'email' => 'Veuillez saisir un courriel valide de 255 caractères maximum.',
            'phone' => 'Le téléphone doit contenir au maximum 20 caractères.',
            'address' => 'L’adresse doit contenir au maximum 255 caractères.',
            'postal_code' => 'Le code postal doit contenir au maximum 20 caractères.',
        ];

        foreach ($messages as $field => $message) {
            if (isset($errors[$field])) {
                $errors[$field] = $message;
            }
        }

        // Vérifier la date et refuser une date future.
        if ($data['birth_date'] !== '') {
            $date = \DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $data['birth_date']
            );

            if (
                !$date
                || $date->format('Y-m-d') !== $data['birth_date']
                || $date > new \DateTimeImmutable('today')
            ) {
                $errors['birth_date'] =
                    'Veuillez saisir une date de naissance valide, non future.';
            }
        }

        // Vérifier que la ville sélectionnée existe.
        if ($data['city_id'] !== '') {
            $cityId = filter_var(
                $data['city_id'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($cityId === false) {
                $errors['city_id'] = 'Veuillez sélectionner une ville valide.';
            } else {
                $cityModel = new City();

                if (!$cityModel->selectId($cityId)) {
                    $errors['city_id'] =
                        'Veuillez sélectionner une ville existante.';
                }
            }
        }

        $userModel = new User();

        if ($errors) {
            return $this->renderEditWithErrors(
                $userId,
                $userModel,
                $errors,
                $data
            );
        }

        $existing = $userModel->unique('email', $data['email'] ?? '');
        if ($existing && (int) $existing['id'] !== $userId) {
            return $this->renderEditWithErrors($userId, $userModel,
                ['email' => 'Ce courriel est déjà utilisé.'], $data);
        }

        $userModel->update([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
        ], $userId);



        $profileModel = new CustomerProfile();
        $profile = $profileModel->findByUserId($userId);
        $profileData = [
            'user_id'     => $userId,
            'phone'       => $data['phone'] ?? null,
            'address'     => $data['address'] ?? null,
            'birth_date'  => !empty($data['birth_date']) ? $data['birth_date'] : null,
            'city_id'     => !empty($data['city_id']) ? (int) $data['city_id'] : null,
            'postal_code' => $data['postal_code'] ?? null,
        ];

        if ($profile) {
            $profileModel->update($profileData, (int) $profile['id']);
        } else {
            $profileModel->insert($profileData);
        }
        $_SESSION['first_name'] = $data['first_name'];
        $_SESSION['last_name'] = $data['last_name'];
        $_SESSION['email'] = $data['email'];
        return View::redirect('account');
    }

    /**
     * GET /account/orders
     */
    public function orders()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }
        $orderModel = new Order();

        return View::render('account/orders', [
            'title'       => 'Mes commandes',
            'isConnected' => true,
            'first_name'  => $_SESSION['first_name'] ?? null,
            'last_name'   => $_SESSION['last_name'] ?? null,
            'role'        => $_SESSION['role'] ?? null,
            'orders'      => $orderModel->getByUser((int) $_SESSION['user_id']),
        ]);
    }

    /**
     * GET /account/order/show?id=5
     */
    public function orderShow(array $data = [])
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return View::redirect('account/orders');
        }

        $orderModel = new Order();
        $order = $orderModel->findByIdAndUser($id, (int) $_SESSION['user_id']);

        if (!$order) {
            return View::redirect('account/orders');
        }

        return View::render('account/order-show', [
            'title'       => 'Détail de la commande',
            'isConnected' => true,
            'first_name'  => $_SESSION['first_name'] ?? null,
            'last_name'   => $_SESSION['last_name'] ?? null,
            'role'        => $_SESSION['role'] ?? null,
            'order'       => $order,
            'items'       => $orderModel->getItems($id),
        ]);
    }

    /**
     * Helper privé
     */
    private function renderEditWithErrors(int $userId, User $userModel, array $errors, array $old)
    {
        $profileModel = new CustomerProfile();
        $provinceModel = new Province();
        $cityModel = new City();

        return View::render('account/edit', [
            'title'             => 'Modifier mon profil',
            'isConnected'       => true,
            'first_name'        => $_SESSION['first_name'] ?? null,
            'last_name'         => $_SESSION['last_name'] ?? null,
            'role'              => $_SESSION['role'] ?? null,
            'user'              => $userModel->selectId($userId),
            'profile'           => $profileModel->findByUserId($userId),
            'provinces'         => $provinceModel->select('name', 'ASC'),
            'cities'            => $cityModel->select('name', 'ASC'),
            'currentProvinceId' => !empty($old['province_id']) ? (int) $old['province_id'] : null,
            'errors'            => $errors,
            'old'               => $old,
        ]);
    }
}