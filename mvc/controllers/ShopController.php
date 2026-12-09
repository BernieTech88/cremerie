<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\Review;
use App\Providers\View;
use App\Providers\Validator;
<<<<<<< HEAD
use App\Models\Favorite;
use App\Models\Product;

class ShopController
{
    /**
     * GET /shops
     * Affiche la liste de toutes les crèmeries (pour tous).
     */
    public function index()
=======
use App\Models\Province;
use App\Models\Favorite;

class ShopController
{
        public function index(array $data = [])
>>>>>>> origin/feature/sprint-2-tests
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

    /**
     * GET /shops/owned
     * Affiche les crèmeries du propriétaire connecté,
     * ou TOUTES les crèmeries si c'est un administrateur.
     */
    public function owned()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $shop = new Shop();

        // L'admin voit tout, le propriétaire ne voit que les siennes
        if (($_SESSION['role'] ?? null) === 'admin') {
            $shops = $shop->select('name', 'ASC');
        } else {
            $shops = $shop->getByOwner($_SESSION['user_id']);
        }

        return View::render('shops/owned', [
            'shops' => $shops
        ]);
    }

    /**
     * GET /shop/create
     */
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

    /**
     * POST /shop/create
     */
    public function store(array $data)
    {
        if (
            !isset($_SESSION['user_id'])
            || !in_array($_SESSION['role'] ?? null, ['owner', 'admin'], true)
        ) {
            return View::redirect('login');
        }
        $data['name'] = trim($data['name'] ?? '');
        $data['address'] = trim($data['address'] ?? '');

        $validator = new Validator();
        $validator->field('name', $data['name'] ?? '')->required()->max(150);
        $validator->field('address', $data['address'] ?? '')->required()->max(255);
        $validator->field('city_id', $data['city_id'] ?? '')->required();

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

<<<<<<< HEAD
            $shopId = $shop->insert([
=======
                $shop->createWithImages([
>>>>>>> origin/feature/sprint-2-tests
                'owner_id' => $_SESSION['user_id'],
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'address' => $data['address'],
                'postal_code' => $data['postal_code'] ?? '',
                'latitude' => null,
                'longitude' => null
                ], $images);

            // Gestion des images (max 3)
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $shopImage = new ShopImage();
                $nombreImages = min(count($_FILES['images']['name']), 3);
                $uploadDir = 'public/uploads/shops/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                for ($i = 0; $i < $nombreImages; $i++) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$i]);
                        $destination = $uploadDir . $fileName;

                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $destination)) {
                            $shopImage->insert([
                                'shop_id'   => $shopId,
                                'image_url' => '/' . $destination,
                                'position'  => $i + 1
                            ]);
                        }
                    }
                }
            }

            return View::redirect('shop/show?id=' . $shopId);
        }

        $city = new City();
<<<<<<< HEAD
=======
        $province = new Province();

>>>>>>> origin/feature/sprint-2-tests
        return View::render('shops/create', [
            'errors' => $errors,
            'shop' => $data,
            'cities' => $city->select('name'),
            'provinces' => $province->select('name')
        ]);
    }

    /**
     * GET /shop/edit
     */
    public function edit(array $data)
    {
        if (
            !isset($_SESSION['role'])
            || !in_array($_SESSION['role'], ['owner', 'admin'], true)
        ) {
            return View::redirect('home');
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return View::redirect('shops');
        }

        $shop = new Shop();
        $city = new City();
        $imageModel = new ShopImage();

        $shopData = $shop->selectId($id);
        if (!$shopData) {
            return View::redirect('shops');
        }

        // SÉCURITÉ : Si c'est un propriétaire, il doit être le créateur
        if ($_SESSION['role'] === 'owner' && $shopData['owner_id'] != $_SESSION['user_id']) {
            return View::redirect('shops');
        }

        return View::render('shops/edit', [
            'shop' => $shopData,
            'cities' => $city->select('name'),
            'images' => $imageModel->getByShop($id)
        ]);
    }

    /**
     * POST /shop/edit
     */
    public function update(array $data)
    {
        if (
            !isset($_SESSION['user_id'])
            || !in_array($_SESSION['role'] ?? null, ['owner', 'admin'], true)
        ) {
            return View::redirect('login');
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return View::redirect('shops');
        }

        $shop = new Shop();
        $shopData = $shop->selectId($id);

        if (!$shopData) {
            return View::redirect('shops');
        }

        // SÉCURITÉ : Un propriétaire ne peut pas modifier la crèmerie d'un autre
        if ($_SESSION['role'] === 'owner' && $shopData['owner_id'] != $_SESSION['user_id']) {
            return View::redirect('shops');
        }

        $validator = new Validator();
        $validator->field('name', $data['name'] ?? '')->required()->max(150);
        $validator->field('address', $data['address'] ?? '')->required()->max(255);
        $validator->field('city_id', $data['city_id'] ?? '')->required();

        if ($validator->isSuccess()) {
            $shop->update([
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'address' => $data['address'],
                'postal_code' => $data['postal_code'] ?? ''
            ], $id);

            // Gestion des images
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $shopImage = new ShopImage();
                $nombreExistantes = $shopImage->countByShop((int)$id);
                $placesDisponibles = 3 - $nombreExistantes;

                if ($placesDisponibles > 0) {
                    $nombreImages = min(count($_FILES['images']['name']), $placesDisponibles);
                    $uploadDir = 'public/uploads/shops/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    for ($i = 0; $i < $nombreImages; $i++) {
                        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                            $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$i]);
                            $destination = $uploadDir . $fileName;

                            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $destination)) {
                                $shopImage->insert([
                                    'shop_id'   => $id,
                                    'image_url' => '/' . $destination,
                                    'position'  => $nombreExistantes + $i + 1
                                ]);
                            }
                        }
                    }
                }
            }

            return View::redirect('shop/show?id=' . $id);
        }

        return View::render('shops/edit', [
            'errors' => $validator->getErrors(),
            'shop' => array_merge($shopData, $data),
            'cities' => (new City())->select('name'),
            'images' => (new ShopImage())->getByShop($id)
        ]);
    }

    /**
     * POST /shop/delete (ou GET selon ta route)
     */
    public function delete(array $data)
    {
        if (
            !isset($_SESSION['user_id'])
            || !in_array($_SESSION['role'] ?? null, ['owner', 'admin'], true)
        ) {
            return View::redirect('login');
        }

        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return View::redirect('shops');
        }

        $shop = new Shop();
        $shopData = $shop->selectId($id);

        if (!$shopData) {
            return View::redirect('shops');
        }

        // ✅ SÉCURITÉ : Un propriétaire ne peut pas supprimer la crèmerie d'un autre
        if ($_SESSION['role'] === 'owner' && $shopData['owner_id'] != $_SESSION['user_id']) {
            return View::redirect('shops');
        }

        $shop->delete($id);
        return View::redirect('shops');
    }

    /**
     * GET /shop/show
     */
    public function show(array $data): void
    {
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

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
        $productModel = new Product();

        $images = array_slice($imageModel->getByShop($id), 0, 3);

        View::render('shops/show', [
            'title' => $shop['name'],
            'shop' => $shop,
            'images' => $images,
            'reviews' => $reviewModel->getByShop($id),
            'products' => $productModel->getByShop($id)
        ]);
    }

    /**
     * GET /shops/favorites
     */
    public function favorites()
    {
        if (!isset($_SESSION['user_id'])){
            return View::redirect('login');
        }

        $favorite = new Favorite();
        $shops = $favorite->getByUser($_SESSION['user_id']);

        return View::render('shops/favorites', [
            'shops' => $shops
        ]);
    }
}