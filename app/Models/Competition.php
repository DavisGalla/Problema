<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sport;

class Competition extends Model
{
    protected $fillable = [
        'name',
        'sport_id',
        'adress',
        'about',
        'date',
        'photo',
    ];

    public function sport(){
        return $this->belongsTo(Sport::class, 'sport_id');
    }

    public function users()
    {
        return $this->belongsToMany(\App\Models\User::class);
    }
}
