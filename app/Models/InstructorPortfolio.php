<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorPortfolio extends Model
{
    protected $fillable = ['instructor_id', 'title', 'description', 'image', 'type'];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}
