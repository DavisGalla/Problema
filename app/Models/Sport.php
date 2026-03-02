<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Competition;

class Sport extends Model
{
    protected $fillable = [
        'name'
    ];

    public function competition(){
         return $this->hasMany(Competition::class, 'keis_id');
    }
}
