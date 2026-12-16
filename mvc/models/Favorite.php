<?php

namespace App\Models;

/**
 * Modèle représentant les favoris d'un client.
 */
class Favorite extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'favorites';

    /**
     * La table possède une clé primaire composée (user_id, shop_id).
     * Le CRUD exige une propriété primaryKey même si elle ne sera
     * pas utilisée ici.
     */
    protected $primaryKey = 'user_id';

    /**
     * Champs autorisés.
     */
    protected $fillable = [
        'user_id',
        'shop_id'
    ];

    /**
     * Vérifie si une crèmerie est dans les favoris.
     */
    public function isFavorite(int $userId, int $shopId): bool
    {
        $sql = "
            SELECT *
            FROM favorites
            WHERE user_id = :user_id
            AND shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Retourne les favoris d'un utilisateur (avec les infos de ville et province).
     */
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
        public function remove(int $userId, int $shopId): bool
    {
        $stmt = $this->prepare("
            DELETE FROM favorites
            WHERE user_id = :user_id
              AND shop_id = :shop_id
        ");

        return $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);
    }
}