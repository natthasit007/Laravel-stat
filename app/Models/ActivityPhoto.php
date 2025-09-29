<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityPhoto extends Model
{
    protected $fillable = ['activity_id', 'image_path', 'is_cover'];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
