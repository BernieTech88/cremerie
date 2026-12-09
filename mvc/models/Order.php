<?php

namespace App\Models;

/**
 * Modèle représentant
 * les commandes.
 */
class Order extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'orders';

    /**
     * Clé primaire.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés.
     */
    protected $fillable = [
        'user_id',
        'order_number',
        'status'
    ];



/**
 * Retourne les commandes
 * d'un utilisateur.
 */

public function getByUser(int $userId): array
{
    $sql = "
        SELECT *
        FROM orders
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ";

    $stmt = $this->prepare($sql);

    $stmt->execute([
        'user_id' => $userId
    ]);

    return $stmt->fetchAll();
}

/**
 * Retourne toutes les commandes.
 */
public function getAllOrders(): array
{
    $sql = "
        SELECT *
        FROM orders
        ORDER BY created_at DESC
    ";

    $stmt = $this->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

}
