<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Prestamo
 *
 * @property $id
 * @property $monto
 * @property $fecha_prestamo
 * @property $estado
 * @property $created_at
 * @property $updated_at
 *
 * @property Cuota[] $cuotas
 * @property TiposPrestamo[] $tiposPrestamos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Prestamo extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['monto', 'fecha_prestamo', 'estado'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cuotas()
    {
        return $this->hasMany(\App\Models\Cuota::class, 'id', 'id_prestamo');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tiposPrestamos()
    {
        return $this->hasMany(\App\Models\TiposPrestamo::class, 'id', 'id_prestamo');
    }
    
}
