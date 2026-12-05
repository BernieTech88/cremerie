<?php

namespace App\Models;

class Favorite extends CRUD
{
    protected $table = 'favorites';

    public function getByUser(int $userId): array
    {
        $sql = "
            SELECT shops.id,
                shops.name,
                shops.address,
                cities.name AS city_name,
                provinces.name AS province_name
            FROM favorites
            JOIN shops ON favorites.shop_id = shops.id
            JOIN cities ON shops.city_id = cities.id
            JOIN provinces ON cities.province_id = provinces.id
            WHERE favorites.user_id = :user_id
            ORDER BY shops.name, shops.id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }
}