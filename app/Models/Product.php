<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    //menentukan field yang boleh diisi
    protected $fillable = [
        'sku',
        'name',
        'description',
        'price',
        'price_discounted',
        'image_path',
    ];
}
