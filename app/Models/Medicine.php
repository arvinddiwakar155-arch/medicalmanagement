<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'genericname',
        'category',
        'company',
        'batchnumber',
        'pprice',
        'sprice',
        'stock',
        'expiry',
        'status'
    
    ];
}
