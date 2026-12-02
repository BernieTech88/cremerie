<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Providers\View;
use App\Providers\Validator;

/**
 * Contrôleur responsable de la gestion
 * des crèmeries.
 */
class ShopController
{
    /**
     * Affiche la liste des crèmeries.
     */
    public function index()
    {
        $shop = new Shop();

        $shops = $shop->select('name');

        return View::render(
            'shops/index',
            [
                'shops' => $shops,
                'role' => $_SESSION['role'] ?? null
            ]
        );
    }

    /**
     * Affiche le formulaire de création
     * d'une crèmerie.
     */
    public function create()
    {
        if (
            !isset($_SESSION['role'])
            ||
            (
                $_SESSION['role'] != 'owner'
                &&
                $_SESSION['role'] != 'admin'
            )
        ) {
            return View::redirect('home');
        }

        $city = new City();

        $cities = $city->select('name');

        return View::render(
            'shops/create',
            [
                'cities' => $cities
            ]
        );
    }

    /**
     * Traite la création d'une nouvelle crèmerie.
     */
    public function store(array $data)
    {
        $validator = new Validator();

        $validator->field('name', $data['name'])
            ->required()
            ->max(150);

        $validator->field('address', $data['address'])
            ->required()
            ->max(255);

        $validator->field('city_id', $data['city_id'])
            ->required();

        if ($validator->isSuccess()) {

            $shop = new Shop();

            $insertData = [
                'owner_id' => $_SESSION['user_id'],
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'],
                'address' => $data['address'],
                'postal_code' => $data['postal_code'],
                'latitude' => null,
                'longitude' => null
            ];

            $shop->insert($insertData);

            return View::redirect('shops');
        }

        $city = new City();

        $cities = $city->select('name');

        $errors = $validator->getErrors();

        return View::render(
            'shops/create',
            [
                'errors' => $errors,
                'shop' => $data,
                'cities' => $cities
            ]
        );
    }
}