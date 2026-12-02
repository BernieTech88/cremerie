<?php

namespace App\Models;

/**
 * Modèle représentant une province.
 */
class Province extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'provinces';

    /**
     * Clé primaire.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés lors des insertions
     * et des mises à jour.
     */
    protected $fillable = [
        'name',
        'code'
    ];
}
