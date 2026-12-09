<?php

namespace App\Models;

/**
 * Modèle représentant une ville.
 */
class City extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'cities';

    /**
     * Clé primaire.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés.
     */
    protected $fillable = [
        'province_id',
        'name'
    ];
        public function getByProvince(int $provinceId): array
    {
        $sql = "
            SELECT id, name
            FROM cities
            WHERE province_id = :province_id
            ORDER BY name, id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['province_id' => $provinceId]);

        return $stmt->fetchAll();
    }
        public function belongsToProvince(int $cityId, int $provinceId): bool
    {
        $sql = "
            SELECT id
            FROM cities
            WHERE id = :city_id
                AND province_id = :province_id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute([
            'city_id' => $cityId,
            'province_id' => $provinceId
        ]);

        return $stmt->fetch() !== false;
    }
}
