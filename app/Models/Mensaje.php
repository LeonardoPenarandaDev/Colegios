<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $fillable = ['remitente_id', 'hilo_id', 'asunto', 'cuerpo', 'adjunto_path', 'adjunto_nombre', 'remitente_eliminado_at'];

    protected function casts(): array
    {
        return [
            'remitente_eliminado_at' => 'datetime',
        ];
    }

    public function remitente()
    {
        return $this->belongsTo(User::class, 'remitente_id');
    }

    public function destinatarios()
    {
        return $this->hasMany(MensajeDestinatario::class);
    }

    public function usuariosDestinatarios()
    {
        return $this->belongsToMany(User::class, 'mensaje_destinatarios')->withPivot(['leido_at', 'eliminado_at']);
    }

    /** Id de la conversación: el del mensaje original. */
    public function raizId(): int
    {
        return $this->hilo_id ?? $this->id;
    }

    public function participa(User $user): bool
    {
        return $this->remitente_id === $user->id
            || $this->destinatarios()->where('user_id', $user->id)->exists();
    }

    /** Mensajes en los que el usuario es remitente o destinatario. */
    public function scopeVisiblePara(Builder $query, User $user): Builder
    {
        return $query->where(fn ($q) => $q
            ->where('remitente_id', $user->id)
            ->orWhereHas('destinatarios', fn ($d) => $d->where('user_id', $user->id)));
    }

    /** Resumen de destinatarios para listados: "Ana Martínez" o "Ana Martínez y 12 más". */
    public function resumenDestinatarios(): string
    {
        $nombres = $this->usuariosDestinatarios->pluck('name');
        if ($nombres->count() <= 2) {
            return $nombres->join(', ');
        }

        return $nombres->first().' y '.($nombres->count() - 1).' más';
    }
}
