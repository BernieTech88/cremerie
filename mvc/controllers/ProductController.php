<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Validator;

/**
 * Contrôleur responsable
 * de la gestion des produits.
 */
class ProductController
{
    /**
     * Affiche le formulaire
     * de création d'un produit.
     */
    public function create()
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

        $shop = new Shop();

        return View::render(
            'product/create',
            [
                'shops' => $shop->select('name')
            ]
        );
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(array $data)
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

        $validator = new Validator();

        $validator->field(
            'name',
            $data['name'] ?? ''
        )->required()->max(150);

        $validator->field(
            'price',
            $data['price'] ?? ''
        )->required();

        $validator->field(
            'shop_id',
            $data['shop_id'] ?? ''
        )->required();

        if ($validator->isSuccess()) {

            $product = new Product();

            $product->insert([
                'shop_id' => $data['shop_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? '',
                'price' => $data['price']
            ]);

            return View::redirect('shops');
        }

        $shop = new Shop();

        return View::render(
            'products/create',
            [
                'errors' => $validator->getErrors(),
                'product' => $data,
                'shops' => $shop->select('name')
            ]
        );
    }

    /**
     * Affiche le formulaire
     * de modification.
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

        $product = new Product();
        $shop = new Shop();

        return View::render(
            'products/edit',
            [
                'product' => $product->selectId($id),
                'shops' => $shop->select('name')
            ]
        );
    }

    /**
     * Met à jour un produit.
     */
    public function update(array $data)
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

        $validator = new Validator();

        $validator->field(
            'name',
            $data['name'] ?? ''
        )->required()->max(150);

        $validator->field(
            'price',
            $data['price'] ?? ''
        )->required();

        if ($validator->isSuccess()) {

            $product = new Product();

            $product->update(
                [
                    'shop_id' => $data['shop_id'],
                    'name' => $data['name'],
                    'description' => $data['description'] ?? '',
                    'price' => $data['price']
                ],
                $data['id']
            );

            return View::redirect('shops');
        }

        return View::redirect(
            'product/edit?id=' . $data['id']
        );
    }

    /**
     * Supprime un produit.
     */
    public function delete(array $data)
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

        $product = new Product();

        $product->delete($id);

        return View::redirect('shops');
    }

    /**
     * Affiche un produit.
     */
    public function show(array $data)
    {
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

        $product = new Product();

        return View::render(
            'product/show',
            [
                'product' => $product->selectId($id)
            ]
        );
    }
}