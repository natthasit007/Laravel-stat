<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['name', 'description', 'event_date', 'cover_photo'];

    public function photos()
    {
        return $this->hasMany(ActivityPhoto::class);
    }
}
