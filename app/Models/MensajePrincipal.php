<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensajePrincipal extends Model
{
    protected $table = 'mensajes_principales';

    protected $fillable = ['titulo', 'mensaje'];

    public static function actual(): self
    {
        return static::firstOrCreate([]);
    }
}
