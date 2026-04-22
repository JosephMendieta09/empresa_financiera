<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Pago
 *
 * @property $id
 * @property $id_cuota
 * @property $fecha_pago
 * @property $monto_pagado
 * @property $metodo_pago
 * @property $created_at
 * @property $updated_at
 *
 * @property Cuota $cuota
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Pago extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_cuota', 'fecha_pago', 'monto_pagado', 'metodo_pago'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cuota()
    {
        return $this->belongsTo(\App\Models\Cuota::class, 'id_cuota', 'id');
    }
    
}
