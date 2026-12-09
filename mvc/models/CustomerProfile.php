<?php

namespace App\Models;

class CustomerProfile extends CRUD
{
    /** la table */
    protected $table = 'customer_profiles';
    /**cle primaireha */
    protected $primaryKey = 'id';
    /**champs */
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'birth_date',
        'city_id',
        'postal_code'
    ];
}