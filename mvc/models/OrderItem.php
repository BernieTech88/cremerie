<?php

namespace App\Models;

/**
 * Modèle représentant
 * les produits d'une commande.
 */
class OrderItem extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'order_items';

    /**
     * Clé nécessaire au CRUD.
     * La table utilise en réalité
     * une clé primaire composée.
     */
    protected $primaryKey = 'order_id';

    /**
     * Champs autorisés.
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal'
    ];
}