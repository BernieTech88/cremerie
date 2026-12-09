<?php

namespace App\Models;

class Shop extends CRUD
{
    protected $table = 'shops';
    protected $primaryKey = 'id';

    protected $fillable = [
        'owner_id',
        'city_id',
        'name',
        'description',
        'address',
        'postal_code',
        'latitude',
        'longitude'
    ];

    public function findWithDetails(int $id): array|false
    {
        $sql = "
            SELECT shops.*,
                cities.name AS city_name,
                provinces.name AS province_name,
                (
                    SELECT AVG(rating)
                    FROM reviews
                    WHERE shop_id = shops.id
                ) AS average_rating
            FROM shops
            JOIN cities ON shops.city_id = cities.id
            JOIN provinces ON cities.province_id = provinces.id
            WHERE shops.id = :id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
 * Retourne les crèmeries
 * appartenant à un propriétaire.
 */
public function getByOwner(
    int $ownerId
): array {

    $sql = "
        SELECT *
        FROM shops
        WHERE owner_id = :owner_id
        ORDER BY name
    ";

    $stmt = $this->prepare($sql);

    $stmt->execute([
        'owner_id' => $ownerId
    ]);

    return $stmt->fetchAll();
}

}