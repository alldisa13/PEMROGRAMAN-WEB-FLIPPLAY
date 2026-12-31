<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'media_id', 'visited_at'];

    protected $casts = ['visited_at' => 'datetime'];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
