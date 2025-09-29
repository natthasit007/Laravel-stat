<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = ['name_th', 'name_en', 'description_th', 'description_en'];
}
