<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermisoModulo extends Model
{
    protected $table = 'permisos_modulo';

    public const MODULOS = [
        'financiero' => 'Financiero',
    ];

    protected $fillable = ['user_id', 'modulo', 'otorgado_por_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function otorgadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'otorgado_por_id');
    }
}
