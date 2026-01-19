<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sentimen extends Model
{

    protected $table = 'sentimens';
    
    protected $fillable = [
        'namaFile','positif','negatif','netral'
    ];

}
