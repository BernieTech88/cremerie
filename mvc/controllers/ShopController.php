<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\Review;
use App\Providers\View;
use App\Providers\Validator;

class ShopController
{
    public function index()
    {
        $shop = new Shop();
        $shops = $shop->select('name');

        return View::render('shops/index', [
            'shops' => $shops,
            'role' => $_SESSION['role'] ?? null
        ]);
    }

    public function create()
    {
        if (
            !isset($_SESSION['role'])
            || !in_array($_SESSION['role'], ['owner', 'admin'], true)
        ) {
            return View::redirect('home');
        }

        $city = new City();

        return View::render('shops/create', [
            'cities' => $city->select('name')
        ]);
    }

    public function store(array $data)
    {
        if (
            !isset($_SESSION['user_id'])
            || !in_array(
                $_SESSION['role'] ?? null,
                ['owner', 'admin'],
                true
            )
        ) {
            return View::redirect('login');
        }

        $validator = new Validator();

        $validator->field('name', $data['name'] ?? '')
            ->required()
            ->max(150);

        $validator->field('address', $data['address'] ?? '')
            ->required()
            ->max(255);

        $validator->field('city_id', $data['city_id'] ?? '')
            ->required();

        if ($validator->isSuccess()) {
            $shop = new Shop();

            $shop->insert([
                'owner_id' => $_SESSION['user_id'],
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'address' => $data['address'],
                'postal_code' => $data['postal_code'] ?? '',
                'latitude' => null,
                'longitude' => null
            ]);

            return View::redirect('shops');
        }

        $city = new City();

        return View::render('shops/create', [
            'errors' => $validator->getErrors(),
            'shop' => $data,
            'cities' => $city->select('name')
        ]);
    }

    public function show(array $data): void
    {
        $id = filter_var(
            $data['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            http_response_code(404);
            echo 'Crèmerie introuvable.';
            return;
        }

        $shopModel = new Shop();
        $shop = $shopModel->findWithDetails($id);

        if ($shop === false) {
            http_response_code(404);
            echo 'Crèmerie introuvable.';
            return;
        }

        $imageModel = new ShopImage();
        $reviewModel = new Review();

        $images = array_slice($imageModel->getByShop($id), 0, 3);

        View::render('shops/show', [
            'title' => $shop['name'],
            'shop' => $shop,
            'images' => $images,
            'reviews' => $reviewModel->getByShop($id)
        ]);
    }
}