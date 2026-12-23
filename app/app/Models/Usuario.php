<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('usuarios')]
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function proyectosComoCliente(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'cliente_id');
    }

    public function proyectosComoDesarrollador(): BelongsToMany
    {
        return $this->belongsToMany(
            Proyecto::class,
            'proyecto_usuario',
            'usuario_id',
            'proyecto_id'
        )->withTimestamps();
    }

    public function solicitudesCambio(): HasMany
    {
        return $this->hasMany(SolicitudCambio::class, 'solicitante_id');
    }
}
