<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Providers\Coordinates;
use App\Models\City;
use App\Models\Province;
use App\Models\ShopImage;
use App\Models\Review;
use App\Models\Favorite;
use App\Models\Product;
use App\Providers\View;
use App\Providers\Validator;

class ShopController
{
    /**
     * GET /shops
     * Affiche la liste de toutes les crèmeries (pour tous).
     */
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

        $sortInput = $data['sort'] ?? 'asc';
        $sort = in_array($sortInput, ['asc', 'desc', 'proximity'], true)
            ? $sortInput : 'asc';
        $position = Coordinates::fromRequest($data);

        $shop = new Shop();
        $province = new Province();
        $city = new City();

        return View::render('shops/index', [
            'shops' => $shop->search($search, $provinceId, $cityId, $sort, $position[0] ?? null, $position[1] ?? null),
            'provinces' => $province->select('name'),
            'cities' => $city->select('name'),
            'search' => $search,
            'province_id' => $provinceId,
            'city_id' => $cityId,
            'sort' => $sort,
            'role' => $_SESSION['role'] ?? null
        ]);
    }

    /**
     * GET /shops/owned
     */
    public function owned()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $shop = new Shop();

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
        $this->validateCoordinates($data, $errors);
        $city = new City();
        $province = new Province();

        if (!$provinceId) {
            $errors['province_id'] = 'Veuillez sélectionner une province valide.';
        }

        if (!$cityId || !$provinceId || !$city->belongsToProvince($cityId, $provinceId)) {
            $errors['city_id'] = 'Veuillez sélectionner une ville de la province choisie.';
        }

        // Nettoyage des URLs d'images (champ name="image_urls[]")
        $imageUrls = $data['image_urls'] ?? [];
        $validUrls = [];
        if (is_array($imageUrls)) {
            foreach (array_slice($imageUrls, 0, 3) as $url) {
                if (!is_string($url) || trim($url) === '') continue;
                $url = trim($url);
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $validUrls[] = $url;
                }
            }
        }

        if (empty($errors)) {
            $shop = new Shop();

            // 1. Création de la crèmerie SANS les images (pour gérer les positions proprement)
            $shopId = $shop->insert([
                'owner_id'    => $_SESSION['user_id'],
                'city_id'     => $data['city_id'],
                'name'        => $data['name'],
                'description' => $data['description'] ?? '',
                'address'     => $data['address'],
                'postal_code' => $data['postal_code'] ?? '',
                'latitude'    => $data['latitude'],
                'longitude'   => $data['longitude']
            ]);

            $shopImage = new ShopImage();
            $position = 1;

            // 2. Insertion des URLs
            foreach ($validUrls as $url) {
                if ($position > 3) break;
                $shopImage->insert([
                    'shop_id'   => $shopId,
                    'image_url' => $url,
                    'position'  => $position
                ]);
                $position++;
            }

            // 3. Upload des fichiers physiques
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $uploadDir = 'public/uploads/shops/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $nombreImages = min(count($_FILES['images']['name']), 3);
                for ($i = 0; $i < $nombreImages; $i++) {
                    if ($position > 3) break; // Limite de 3 images au total
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$i]);
                        $destination = $uploadDir . $fileName;

                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $destination)) {
                            $shopImage->insert([
                                'shop_id'   => $shopId,
                                'image_url' => '/' . $destination,
                                'position'  => $position
                            ]);
                            $position++;
                        }
                    }
                }
            }

            return View::redirect('shop/show?id=' . $shopId);
        }

        return View::render('shops/create', [
            'errors'    => $errors,
            'shop'      => $data,
            'cities'    => $city->select('name'),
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

        if ($_SESSION['role'] === 'owner' && $shopData['owner_id'] != $_SESSION['user_id']) {
            return View::redirect('shops');
        }
                $province = new Province();
        $currentCity = $city->selectId((int) $shopData['city_id']);
        $shopData['province_id'] = $currentCity
            ? $currentCity['province_id']
            : '';

        return View::render('shops/edit', [
            'shop'   => $shopData,
            'cities' => $city->select('name'),
            'provinces' => $province->select('name'),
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

        if ($_SESSION['role'] === 'owner' && $shopData['owner_id'] != $_SESSION['user_id']) {
            return View::redirect('shops');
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
        $this->validateCoordinates($data, $errors);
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
                $shopImage = new ShopImage();
        $existingImages = $shopImage->getByShop((int) $id);
        $allowedImageIds = array_map(
            'intval',
            array_column($existingImages, 'id')
        );

        $deleteIds = [];
        $requestedDeletes = $data['delete_images'] ?? [];

        if (!is_array($requestedDeletes)) {
            $errors['images'] = 'Sélection de photos invalide.';
        } else {
            foreach ($requestedDeletes as $imageId) {
                $imageId = filter_var(
                    $imageId,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                if (
                    !$imageId
                    || !in_array($imageId, $allowedImageIds, true)
                ) {
                    $errors['images'] = 'Sélection de photos invalide.';
                    continue;
                }

                $deleteIds[] = $imageId;
            }
        }

        $deleteIds = array_values(array_unique($deleteIds));
        $data['delete_images'] = $deleteIds;
                $imageUrls = $data['image_urls'] ?? [];
        $validUrls = [];

        if (!is_array($imageUrls)) {
            $errors['images'] = 'Format des photos invalide.';
        } else {
            if (count($imageUrls) > 3) {
                $errors['images'] =
                    'Vous pouvez ajouter trois photos maximum.';
            }

            foreach (array_slice($imageUrls, 0, 3) as $url) {
                if (!is_string($url)) {
                    $errors['images'] = 'URL de photo invalide.';
                    continue;
                }

                $url = trim($url);

                if ($url === '') {
                    continue;
                }

                $scheme = strtolower(
                    parse_url($url, PHP_URL_SCHEME) ?? ''
                );

                if (
                    strlen($url) > 255
                    || !filter_var($url, FILTER_VALIDATE_URL)
                    || !in_array($scheme, ['http', 'https'], true)
                ) {
                    $errors['images'] =
                        'Chaque photo doit avoir une URL http ou https valide de 255 caractères maximum.';
                    continue;
                }

                $validUrls[] = $url;
            }
        }

        $data['image_urls'] = $validUrls ?: [''];
                $fileCount = 0;
        $uploadErrors = $_FILES['images']['error'] ?? [];

        if (!is_array($uploadErrors)) {
            $errors['images'] = 'Format des fichiers invalide.';
        } else {
            foreach ($uploadErrors as $uploadError) {
                if ($uploadError === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                $fileCount++;

                if ($uploadError !== UPLOAD_ERR_OK) {
                    $errors['images'] =
                        'Un fichier n’a pas pu être téléversé. Sélectionnez-le à nouveau.';
                }
            }
        }

        $remainingCount = count($existingImages) - count($deleteIds);
        $totalCount = $remainingCount + count($validUrls) + $fileCount;

        if ($totalCount > 3) {
            $errors['images'] =
                'Trois photos maximum au total. Retirez une photo avant d’en ajouter une autre.';
        }

        if (empty($errors)) {
            $shop->update([
                'city_id'     => $data['city_id'],
                'name'        => $data['name'],
                'description' => $data['description'] ?? '',
                'address'     => $data['address'],
                'postal_code' => $data['postal_code'] ?? '',
                'latitude'    => $data['latitude'],
                'longitude'   => $data['longitude']
            ], $id);

            $shopImage = new ShopImage();

            // 1. SUPPRESSION des images cochées
                       foreach ($deleteIds as $imageId) {
                $shopImage->delete($imageId);
            }

            // On recalcule le nombre d'images restantes
            $nombreExistantes = $shopImage->countByShop((int)$id);
            $position = $nombreExistantes + 1;

            // 2. AJOUT des nouvelles URLs
            $imageUrls = $data['image_urls'] ?? [];
            if (is_array($imageUrls)) {
                foreach (array_slice($imageUrls, 0, 3) as $url) {
                    if ($position > 3) break;
                    if (!is_string($url) || trim($url) === '') continue;

                    $url = trim($url);
                    if (filter_var($url, FILTER_VALIDATE_URL)) {
                        $shopImage->insert([
                            'shop_id'   => $id,
                            'image_url' => $url,
                            'position'  => $position
                        ]);
                        $position++;
                    }
                }
            }

            // 3. AJOUT des nouveaux fichiers physiques
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $uploadDir = 'public/uploads/shops/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $nombreImages = min(count($_FILES['images']['name']), 3);
                for ($i = 0; $i < $nombreImages; $i++) {
                    if ($position > 3) break; // Limite de 3 au total

                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$i]);
                        $destination = $uploadDir . $fileName;

                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $destination)) {
                            $shopImage->insert([
                                'shop_id'   => $id,
                                'image_url' => '/' . $destination,
                                'position'  => $position
                            ]);
                            $position++;
                        }
                    }
                }
            }

            return View::redirect('shop/show?id=' . $id);
        }

            return View::render('shops/edit', [
            'errors' => $errors,
            'shop' => array_merge($shopData, $data),
            'cities' => $city->select('name'),
            'provinces' => (new Province())->select('name'),
            'images' => (new ShopImage())->getByShop($id)
        ]);
    }

    /**
     * POST /shop/delete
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
                $isFavorite = false;

        if (isset($_SESSION['user_id'])) {
            $favorite = new Favorite();
            $isFavorite = $favorite->isFavorite(
                (int) $_SESSION['user_id'],
                (int) $id
            );
        }

        View::render('shops/show', [
            'title'    => $shop['name'],
            'shop'     => $shop,
            'images'   => $images,
            'reviews'  => $reviewModel->getByShop($id),
            'products' => $productModel->getByShop($id),
            'isFavorite' => $isFavorite
        ]);
    }

    /**
     * GET /shops/favorites
     */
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
     * Valide les coordonnées facultatives d’une crèmerie.
     */
    private function validateCoordinates(array &$data, array &$errors): void
    {
        foreach (['latitude' => 90, 'longitude' => 180] as $field => $limit) {
            $raw = $data[$field] ?? '';

            if (!is_string($raw)) {
                $errors[$field] = 'Veuillez saisir une coordonnée valide.';
                $data[$field] = null;
                continue;
            }

            $raw = trim($raw);
            $data[$field] = $raw;

            if ($raw === '') {
                $data[$field] = null;
                continue;
            }

            $value = filter_var($raw, FILTER_VALIDATE_FLOAT);

            if (
                $value === false
                || !is_finite($value)
                || $value < -$limit
                || $value > $limit
            ) {
                $errors[$field] =
                    "La coordonnée doit être comprise entre -$limit et $limit.";
                continue;
            }

            $data[$field] = $value;
        }

        if (
            ($data['latitude'] === null)
            !== ($data['longitude'] === null)
        ) {
            $errors['coordinates'] =
                'Veuillez renseigner la latitude et la longitude ensemble.';
        }
    }
}
