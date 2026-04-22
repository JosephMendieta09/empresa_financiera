<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposPrestamo
 *
 * @property $id
 * @property $id_cliente
 * @property $id_prestamo
 * @property $nombre
 * @property $interes
 * @property $plazo_meses
 * @property $descripcion
 * @property $created_at
 * @property $updated_at
 *
 * @property Cliente $cliente
 * @property Prestamo $prestamo
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TiposPrestamo extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_cliente', 'id_prestamo', 'nombre', 'interes', 'plazo_meses', 'descripcion'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'id_cliente', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function prestamo()
    {
        return $this->belongsTo(\App\Models\Prestamo::class, 'id_prestamo', 'id');
    }
    
}
