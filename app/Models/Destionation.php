<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Destionation extends Model
{
    use HasFactory;

    protected $table = 'destionations';
    protected $fillable = [
        'name',
        'description',
        'country_code',
        'type',
    ];
}
