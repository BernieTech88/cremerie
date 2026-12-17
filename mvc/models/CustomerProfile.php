<?php

namespace App\Models;

/**
 * Modèle représentant le profil complémentaire d'un client.
 */
class CustomerProfile extends CRUD
{
    protected $table = 'customer_profiles';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'birth_date',
        'city_id',
        'postal_code'
    ];

    /**
     * Retourne le profil d'un utilisateur, avec :
     * - le nom de la ville (city_name)
     * - le nom de la province (province_name)
     * - l'id de la province (province_id)
     */
    public function findByUserId(int $userId): ?array
    {
        $sql = "
            SELECT
                cp.*,
                c.name AS city_name,
                p.id AS province_id,
                p.name AS province_name
            FROM customer_profiles cp
            LEFT JOIN cities c    ON c.id = cp.city_id
            LEFT JOIN provinces p ON p.id = c.province_id
            WHERE cp.user_id = :user_id
            LIMIT 1
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        $row = $stmt->fetch();
        return $row ?: null;
    }
}