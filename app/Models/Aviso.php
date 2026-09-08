<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aviso extends Model
{
    protected $table = 'avisos';

    public const COLORES = [
        'indigo' => 'from-indigo-600 to-fuchsia-600',
        'amber' => 'from-amber-500 to-orange-500',
        'emerald' => 'from-emerald-700 to-emerald-500',
        'rose' => 'from-rose-600 to-pink-600',
        'slate' => 'from-slate-700 to-slate-500',
    ];

    protected $fillable = ['titulo', 'mensaje', 'color', 'orden', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function claseGradiente(): string
    {
        return self::COLORES[$this->color] ?? self::COLORES['indigo'];
    }
}
