<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['address', 'latitude', 'longitude'];

    public function products()
    {
        return $this->hasMany(Product::class, 'locations_id');
    }
}
