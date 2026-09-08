<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['nombre', 'jefe_id'];

    public function jefe()
    {
        return $this->belongsTo(User::class, 'jefe_id');
    }
}
