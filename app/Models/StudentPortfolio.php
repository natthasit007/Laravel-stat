<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortfolio extends Model
{
    protected $fillable = ['student_name', 'project_name', 'presentation', 'year', 'image'];
}
