<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'users_id',
        'title',
        'description',
        'locations_id',
        'price',
        'luas_tanah',
        'luas_bangunan',
        'statuses_id',
        'types_id',
        'is_for_sale'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'locations_id');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'types_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'statuses_id');
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'products_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_product');
    }
}
