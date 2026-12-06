<?php

namespace App\Controllers;

use App\Models\Shop;

use App\Models\City;

class ApiController
{
    public function searchShops(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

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
        $shops = $shop->search($search, $provinceId, $cityId, $sort);

        echo json_encode(
            ['shops' => $shops],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }
        public function citiesByProvince(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $provinceId = filter_var(
            $data['province_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($provinceId === false || $provinceId === null) {
            http_response_code(400);

            echo json_encode([
                'error' => 'Veuillez sélectionner une province valide.'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $city = new City();

        echo json_encode(
            ['cities' => $city->getByProvince($provinceId)],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }
}