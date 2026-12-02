<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HalalPlace extends Model
{
    protected $table = 'halal_places';

    protected $fillable = ['place_name', 'city_name', 'certifier', 'checked_on', 'current', 'cuisine', 'note'];

    protected $casts = ['checked_on' => 'date', 'current' => 'boolean'];
}
