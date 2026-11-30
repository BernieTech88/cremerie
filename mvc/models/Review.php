<?php

namespace App\Models;

class Review extends CRUD
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';

    public function getByShop(int $shopId): array
    {
        $sql = "
            SELECT reviews.rating,
                reviews.comment,
                reviews.created_at,
                users.first_name
            FROM reviews
            JOIN users ON reviews.user_id = users.id
            WHERE reviews.shop_id = :shop_id
            ORDER BY reviews.created_at DESC, reviews.id DESC
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll();
    }
}