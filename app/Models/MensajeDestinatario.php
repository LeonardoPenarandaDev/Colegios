<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensajeDestinatario extends Model
{
    protected $table = 'mensaje_destinatarios';

    protected $fillable = ['mensaje_id', 'user_id', 'leido_at', 'eliminado_at'];

    protected function casts(): array
    {
        return [
            'leido_at' => 'datetime',
            'eliminado_at' => 'datetime',
        ];
    }

    public function mensaje()
    {
        return $this->belongsTo(Mensaje::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
