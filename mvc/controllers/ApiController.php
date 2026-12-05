<?php

namespace App\Controllers;

use App\Models\Shop;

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
}