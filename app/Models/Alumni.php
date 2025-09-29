<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $fillable = ['name', 'position', 'company', 'role', 'image'];
}
