<?php

namespace App\Models;

/**
 * Modèle représentant les avis
 * laissés par les clients.
 */
class Review extends CRUD
{
    /**
     * Nom de la table associée.
     */
    protected $table = 'reviews';

    /**
     * Clé primaire de la table.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés lors
     * des insertions et mises à jour.
     */
    protected $fillable = [
        'user_id',
        'shop_id',
        'rating',
        'comment'
    ];

    /**
     * Retourne tous les avis
     * d'une crèmerie.
     */
    public function getByShop(int $shopId): array
    {
        $sql = "
            SELECT
                reviews.rating,
                reviews.comment,
                reviews.created_at,
                users.first_name
            FROM reviews
            JOIN users
                ON reviews.user_id = users.id
            WHERE reviews.shop_id = :shop_id
            ORDER BY reviews.created_at DESC,
                     reviews.id DESC
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->fetchAll();
    }
        public function hasByUser(int $userId, int $shopId): bool
    {
        $stmt = $this->prepare("
            SELECT id
            FROM reviews
            WHERE user_id = :user_id
              AND shop_id = :shop_id
            LIMIT 1
        ");

        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);

        return $stmt->fetchColumn() !== false;
    }
}