<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerInformativo extends Model
{
    protected $table = 'banner_informativo';

    protected $fillable = ['mensaje', 'imagen_path', 'enlace', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public static function actual(): self
    {
        return static::firstOrCreate([]);
    }
}
