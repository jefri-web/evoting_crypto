<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = ['number', 'name', 'vision_mission', 'photo'];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
