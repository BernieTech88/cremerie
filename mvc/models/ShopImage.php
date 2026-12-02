<?php

namespace App\Models;

/**
 * Modèle représentant les images
 * associées à une crèmerie.
 *
 * Une crèmerie peut posséder
 * jusqu'à trois images.
 */
class ShopImage extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'shop_images';

    /**
     * Clé primaire.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés lors des insertions
     * et des mises à jour.
     */
    protected $fillable = [
        'shop_id',
        'image_url',
        'position'
    ];

    /**
     * Retourne toutes les images
     * d'une crèmerie.
     */
    public function getByShop(int $shopId)
    {
        $sql = "
            SELECT *
            FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position
        ";

        $stmt = $this->prepare($sql);

        $stmt->bindValue(
            ':shop_id',
            $shopId
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Compte le nombre d'images
     * associées à une crèmerie.
     */
    public function countByShop(int $shopId)
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM shop_images
            WHERE shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->bindValue(
            ':shop_id',
            $shopId
        );

        $stmt->execute();

        $result = $stmt->fetch();

        return $result['total'];
    }
}