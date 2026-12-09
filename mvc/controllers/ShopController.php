<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\ShopImage;
use App\Models\Review;
use App\Providers\View;
use App\Providers\Validator;
use App\Models\Favorite;
use App\Models\Product;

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


/**
 * Affiche le formulaire
 * de modification d'une crèmerie.
 */
public function edit(array $data)
{
    if (
        !isset($_SESSION['role'])
        || !in_array(
            $_SESSION['role'],
            ['owner', 'admin'],
            true
        )
    ) {
        return View::redirect('home');
    }

    $id = filter_var(
        $data['id'] ?? null,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1
            ]
        ]
    );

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

    return View::render(
        'shops/edit',
        [
            'shop' => $shopData,
            'cities' => $city->select('name'),
            'images' => $imageModel->getByShop($id)
        ]
    );

}

    /**
 * Met à jour une crèmerie.
 */
public function update(array $data){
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

    $validator->field(
        'name',
        $data['name'] ?? ''
    )
    ->required()
    ->max(150);

    $validator->field(
        'address',
        $data['address'] ?? ''
    )
    ->required()
    ->max(255);

    $validator->field(
        'city_id',
        $data['city_id'] ?? ''
    )
    ->required();

    if ($validator->isSuccess()) {

        $shop = new Shop();

        $shop->update(
            [
                'city_id' => $data['city_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'address' => $data['address'],
                'postal_code' => $data['postal_code'] ?? ''
            ],
            $data['id']
        );

        /*
         * Ajout d'images.
         * Maximum de 3 images par crèmerie.
         */
        if (
            isset($_FILES['images'])
            && !empty($_FILES['images']['name'][0])
        ) {

            $shopImage = new ShopImage();

            $nombreExistantes =
                $shopImage->countByShop(
                    (int)$data['id']
                );

            $placesDisponibles =
                3 - $nombreExistantes;

            if ($placesDisponibles > 0) {

                $nombreImages = min(
                    count($_FILES['images']['name']),
                    $placesDisponibles
                );

                $uploadDir =
                    'public/uploads/shops/';

                if (!is_dir($uploadDir)) {

                    mkdir(
                        $uploadDir,
                        0777,
                        true
                    );
                }

                for (
                    $i = 0;
                    $i < $nombreImages;
                    $i++
                ) {

                    if (
                        $_FILES['images']['error'][$i]
                        === UPLOAD_ERR_OK
                    ) {

                        $fileName =
                            uniqid()
                            . '_'
                            . basename(
                                $_FILES['images']['name'][$i]
                            );

                        $destination =
                            $uploadDir
                            . $fileName;

                        if (
                            move_uploaded_file(
                                $_FILES['images']['tmp_name'][$i],
                                $destination
                            )
                        ) {

                            $shopImage->insert([
                                'shop_id'   => $data['id'],
                                'image_url' => '/' . $destination,
                                'position'  => $nombreExistantes + $i + 1
                            ]);
                        }
                    }
                }
            }
        }

        return View::redirect(
            'shop/show?id=' . $data['id']
        );
    }

    return View::redirect(
        'shop/edit?id=' . $data['id']
    );

}









/**
 * Enregistre une nouvelle crèmerie.
 */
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

    $validator->field(
        'name',
        $data['name'] ?? ''
    )
    ->required()
    ->max(150);

    $validator->field(
        'address',
        $data['address'] ?? ''
    )
    ->required()
    ->max(255);

    $validator->field(
        'city_id',
        $data['city_id'] ?? ''
    )
    ->required();

    if ($validator->isSuccess()) {

        $shop = new Shop();

        /*
         * Création de la crèmerie.
         */
        $shopId = $shop->insert([
            'owner_id' => $_SESSION['user_id'],
            'city_id' => $data['city_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'address' => $data['address'],
            'postal_code' => $data['postal_code'] ?? '',
            'latitude' => null,
            'longitude' => null
        ]);

        /*
         * Téléversement des images.
         * Maximum de 3 images.
         */
        if (
            isset($_FILES['images'])
            && !empty($_FILES['images']['name'][0])
        ) {

            $shopImage = new ShopImage();

            $nombreImages = min(
                count($_FILES['images']['name']),
                3
            );

            /*
             * Dossier de destination.
             */
            $uploadDir =
                'public/uploads/shops/';

            if (!is_dir($uploadDir)) {

                mkdir(
                    $uploadDir,
                    0777,
                    true
                );
            }

            /*
             * Traitement de chaque image.
             */
            for (
                $i = 0;
                $i < $nombreImages;
                $i++
            ) {

                if (
                    $_FILES['images']['error'][$i]
                    === UPLOAD_ERR_OK
                ) {

                    $fileName =
                        uniqid()
                        . '_'
                        . basename(
                            $_FILES['images']['name'][$i]
                        );

                    $destination =
                        $uploadDir
                        . $fileName;

                    /*
                     * Déplacement du fichier.
                     */
                    if (
                        move_uploaded_file(
                            $_FILES['images']['tmp_name'][$i],
                            $destination
                        )
                    ) {

                        /*
                         * Enregistrement en base.
                         */
                        $shopImage->insert([
                            'shop_id'   => $shopId,
                            'image_url' => '/' . $destination,
                            'position'  => $i + 1
                        ]);
                    }
                }
            }
        }

        /*
         * Redirection vers la fiche
         * de la nouvelle crèmerie.
         */
        return View::redirect(
            'shop/show?id=' . $shopId
        );
    }

    $city = new City();

    return View::render(
        'shops/create',
        [
            'errors' => $validator->getErrors(),
            'shop' => $data,
            'cities' => $city->select('name')
        ]
    );
}




    /*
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
    }*/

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
        $productModel = new Product();

        $images = array_slice(
        $imageModel->getByShop($id),
        0,
        3
        );

        View::render('shops/show', [
        'title' => $shop['name'],
        'shop' => $shop,
        'images' => $images,
        'reviews' => $reviewModel->getByShop($id),
        'products' => $productModel->getByShop($id)
        ]);
    }


    /**
 * Affiche les crèmeries favorites
 * du client connecté.
 */
public function favorites()
{
   if (!isset($_SESSION['user_id'])){
        return View::redirect('login');
    }

    $favorite = new favorite();

    $shops = $favorite->getByUser(
        $_SESSION['user_id']
    );

    return View::render(
        'shops/favorites',
       [
            'shops' => $shops
        ]
    );
}



/**
 * Affiche les crèmeries du propriétaire connecté.
 */
public function owned()
{
    if (!isset($_SESSION['user_id'])) {
        return View::redirect('login');
    }

    $shop = new Shop();

    $shops = $shop->getByOwner(
        $_SESSION['user_id']
    );

    return View::render(
        'shops/owned',
        [
            'shops' => $shops
        ]
    );
}




}