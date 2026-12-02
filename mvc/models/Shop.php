<?php

namespace App\Models;
/*** Modèle représentant une crèmerie.*/
class Shop extends CRUD
{
    /*nom de la tavle */
    protected $table = "shops";

    protected $primaryKey = "id";

    /* les champs*/
    protected $fillable = [
        "owner_id",
        "city_id",
        "name",
        "description",
        "address",
        "postal_code",
        "latitude",
        "longitude"
    ];
}