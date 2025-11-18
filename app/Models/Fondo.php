<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fondo extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table= 'fondo';
    protected $fillable = [
        'id',
    ];
}
