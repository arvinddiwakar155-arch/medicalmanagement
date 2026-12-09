<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'icontype',
        'productcount',
        'stock',
        'desc'
    ];
}
