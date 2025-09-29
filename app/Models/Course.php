<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name_th', 'name_en', 'credits', 'tuition', 'language', 'course_year'];
}
