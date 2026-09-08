<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'role', 'active', 'photo_path', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'active' => 'boolean',
        ];
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->join('');
    }

    public function hojaVida()
    {
        return $this->hasOne(HojaVida::class);
    }

    public function datosAcudiente()
    {
        return $this->hasOne(DatosAcudiente::class);
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoPersonal::class);
    }

    public function permisosModulo()
    {
        return $this->hasMany(PermisoModulo::class);
    }

    public function puedeAcceder(string $modulo): bool
    {
        if ($this->role === UserRole::Directivo) {
            return true;
        }

        return $this->permisosModulo()->where('modulo', $modulo)->exists();
    }

    public function puedeEditarDashboard(): bool
    {
        return in_array($this->role, [UserRole::Directivo, UserRole::Administrativo], true);
    }

    public function estudiantesACargo()
    {
        return $this->belongsToMany(Estudiante::class, 'acudientes_estudiantes', 'acudiente_user_id', 'estudiante_id')
            ->withPivot('parentesco')
            ->withTimestamps();
    }
}
