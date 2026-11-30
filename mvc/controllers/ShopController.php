<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\ShopImage;
use App\Models\Review;
use App\Providers\View;

class ShopController
{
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

        View::render('shops/show', [
            'title' => $shop['name'],
            'shop' => $shop,
            'images' => $imageModel->getByShop($id),
            'reviews' => $reviewModel->getByShop($id),
        ]);
    }
}