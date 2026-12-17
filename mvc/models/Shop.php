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

    public function search(
    string $search = '',
    int $provinceId = 0,
    int $cityId = 0,
    string $sort = 'asc',
    ?float $userLat = null,
    ?float $userLng = null
): array {
    $sql = "
        SELECT shops.*,
            cities.name AS city_name,
            provinces.name AS province_name
    ";

    $params = [];

    // Si on trie par proximité ET qu'on a les coordonnées de l'utilisateur,
    // on ajoute la colonne distance (formule de Haversine, en km)
    if ($sort === 'proximity' && $userLat !== null && $userLng !== null) {
        $sql .= ",
            (
                6371 * acos(
                    cos(radians(:lat)) * cos(radians(shops.latitude)) *
                    cos(radians(shops.longitude) - radians(:lng)) +
                    sin(radians(:lat)) * sin(radians(shops.latitude))
                )
            ) AS distance
        ";
        $params['lat'] = $userLat;
        $params['lng'] = $userLng;
    }

    $sql .= "
        FROM shops
        JOIN cities ON shops.city_id = cities.id
        JOIN provinces ON cities.province_id = provinces.id
        WHERE 1 = 1
    ";

    if ($search !== '') {
        $sql .= " AND shops.name LIKE :search";
        $params['search'] = '%' . $search . '%';
    }

    if ($provinceId > 0) {
        $sql .= " AND provinces.id = :province_id";
        $params['province_id'] = $provinceId;
    }

    if ($cityId > 0) {
        $sql .= " AND cities.id = :city_id";
        $params['city_id'] = $cityId;
    }

    // Tri
    if ($sort === 'proximity' && $userLat !== null && $userLng !== null) {
        // Exclure les crèmeries sans coordonnées (distance NULL) et trier par distance croissante
        $sql .= " AND shops.latitude IS NOT NULL AND shops.longitude IS NOT NULL
                  ORDER BY distance ASC, shops.name ASC";
    } elseif ($sort === 'desc') {
        $sql .= " ORDER BY shops.name DESC, shops.id DESC";
    } else {
        $sql .= " ORDER BY shops.name ASC, shops.id ASC";
    }

    $stmt = $this->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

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
     * Retourne les crèmeries appartenant à un propriétaire.
     * (Branche feature/client)
     */
    public function getByOwner(int $ownerId): array
    {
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

    /**
     * Crée une crèmerie + ses images dans une transaction.
     * Retourne l'ID de la crèmerie créée.
     * (Branche feature/sprint-2-tests)
     */
    public function createWithImages(array $data, array $images): int
    {
        $this->beginTransaction();

        try {
            $shopId = $this->insert($data);

            if ($shopId === false) {
                throw new \RuntimeException(
                    'Impossible de créer la crèmerie.'
                );
            }

            $sql = "
                INSERT INTO shop_images (shop_id, image_url, position)
                VALUES (:shop_id, :image_url, :position)
            ";

            $stmt = $this->prepare($sql);

            foreach ($images as $index => $imageUrl) {
                // On n'insère pas les URLs vides (cf. ShopController::store
                // qui envoie [''] quand aucune URL n'est fournie)
                if ($imageUrl === '') {
                    continue;
                }

                $stmt->execute([
                    'shop_id'   => $shopId,
                    'image_url' => $imageUrl,
                    'position'  => $index + 1
                ]);
            }

            $this->commit();

            return (int) $shopId;
        } catch (\Throwable $error) {
            $this->rollBack();
            throw $error;
        }
    }
}