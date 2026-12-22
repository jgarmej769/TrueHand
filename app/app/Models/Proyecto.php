<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('proyectos')]
#[Fillable([
    'cliente_id',
    'nombre',
    'descripcion',
    'presupuesto_inicial',
    'fecha_entrega_prevista'
])]
class Proyecto extends Model
{
    protected function casts(): array
    {
        return [
            'presupuesto_inicial' => 'decimal:2',
            'fecha_entrega_prevista' => 'date',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }
    public function solicitudesCambio(): HasMany
    {
    return $this->hasMany(SolicitudCambio::class, 'proyecto_id');
    }
}
