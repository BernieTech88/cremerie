<?php

namespace App\Models;

/**
 * Modèle représentant
 * les produits vendus par
 * une crèmerie.
 */
class Product extends CRUD
{
    /**
     * Nom de la table associée.
     */
    protected $table = 'products';

    /**
     * Clé primaire de la table.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés lors
     * des insertions et mises à jour.
     */
    protected $fillable = [
        'shop_id',
        'name',
        'description',
        'price'
    ];

    /**
     * Retourne tous les produits
     * d'une crèmerie.
     */
    public function getByShop(
        int $shopId
    ): array {

        $sql = "
            SELECT *
            FROM products
            WHERE shop_id = :shop_id
            ORDER BY name
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->fetchAll();
    }
}