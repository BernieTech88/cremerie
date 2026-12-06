<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\Review;
use App\Providers\View;
use App\Providers\Validator;
use App\Models\Province;
use App\Models\Favorite;

class ShopController
{
        public function index(array $data = [])
    {
        $search = is_string($data['search'] ?? null)
            ? trim($data['search'])
            : '';

        $provinceId = filter_var(
            $data['province_id'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        ) ?: 0;

        $cityId = filter_var(
            $data['city_id'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        ) ?: 0;

        $sort = ($data['sort'] ?? '') === 'desc' ? 'desc' : 'asc';

        $shop = new Shop();
        $province = new Province();
        $city = new City();

        return View::render('shops/index', [
            'shops' => $shop->search($search, $provinceId, $cityId, $sort),
            'provinces' => $province->select('name'),
            'cities' => $city->select('name'),
            'search' => $search,
            'province_id' => $provinceId,
            'city_id' => $cityId,
            'sort' => $sort,
            'role' => $_SESSION['role'] ?? null
        ]);
    }
    public function favorites()
{
    if (!isset($_SESSION['user_id'])) {
        return View::redirect('login');
    }

    $favorite = new Favorite();

    return View::render('shops/favorites', [
        'title' => 'Mes favoris',
        'shops' => $favorite->getByUser((int) $_SESSION['user_id'])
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
        $province = new Province();

        return View::render('shops/create', [
            'cities' => $city->select('name'),
            'provinces' => $province->select('name')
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
        $data['name'] = trim($data['name'] ?? '');
        $data['address'] = trim($data['address'] ?? '');

        $validator = new Validator();

        $validator->field('name', $data['name'] ?? '')
            ->required()
            ->max(150);

        $validator->field('address', $data['address'] ?? '')
            ->required()
            ->max(255);

        $validator->field('city_id', $data['city_id'] ?? '')
            ->required();

                $provinceId = filter_var(
            $data['province_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $cityId = filter_var(
            $data['city_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $errors = $validator->getErrors() ?? [];
        $city = new City();

        if (!$provinceId) {
            $errors['province_id'] =
                'Veuillez sélectionner une province valide.';
        }

        if (
            !$cityId
            || !$provinceId
            || !$city->belongsToProvince($cityId, $provinceId)
        ) {
            $errors['city_id'] =
                'Veuillez sélectionner une ville de la province choisie.';
        }
                $imageUrls = $data['images'] ?? [];
        $images = [];

        if (!is_array($imageUrls)) {
            $errors['images'] = 'Le format des photos est invalide.';
            $imageUrls = [];
        }

        if (count($imageUrls) > 3) {
            $errors['images'] = 'Vous pouvez ajouter trois photos maximum.';
        }

        foreach (array_slice($imageUrls, 0, 3) as $imageUrl) {
            if (!is_string($imageUrl)) {
                $errors['images'] = 'Chaque URL doit être du texte.';
                continue;
            }

            $imageUrl = trim($imageUrl);

            if ($imageUrl === '') {
                continue;
            }

            $scheme = strtolower(
                parse_url($imageUrl, PHP_URL_SCHEME) ?? ''
            );

            if (
                strlen($imageUrl) > 255
                || !filter_var($imageUrl, FILTER_VALIDATE_URL)
                || !in_array($scheme, ['http', 'https'], true)
            ) {
                $errors['images'] =
                    'Chaque photo doit avoir une URL http ou https valide '
                    . 'de 255 caractères maximum.';
            }

            $images[] = $imageUrl;
        }

        $data['images'] = $images ?: [''];
        if (empty($errors)) {
            $shop = new Shop();

                $shop->createWithImages([
                'owner_id' => $_SESSION['user_id'],
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'address' => $data['address'],
                'postal_code' => $data['postal_code'] ?? '',
                'latitude' => null,
                'longitude' => null
                ], $images);

            return View::redirect('shops');
        }

        $city = new City();
        $province = new Province();

        return View::render('shops/create', [
            'errors' => $errors,
            'shop' => $data,
            'cities' => $city->select('name'),
            'provinces' => $province->select('name')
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