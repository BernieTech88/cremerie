<?php

namespace App\Models;

class ShopImage extends CRUD
{
    protected $table = 'shop_images';
    protected $primaryKey = 'id';

    protected $fillable = [
        'shop_id',
        'image_url',
        'position'
    ];

    public function getByShop(int $shopId): array
    {
        $sql = "
            SELECT *
            FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position, id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll();
    }

    public function countByShop(int $shopId): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM shop_images
            WHERE shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return (int) $stmt->fetchColumn();
    }
}