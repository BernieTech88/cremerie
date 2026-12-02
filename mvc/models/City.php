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
}