<?php

namespace App\Models;

class ShopImage extends CRUD
{
    protected $table = 'shop_images';
    protected $primaryKey = 'id';

    public function getByShop(int $shopId): array
    {
        $sql = "
            SELECT image_url, position
            FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position, id
            LIMIT 3
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll();
    }
}