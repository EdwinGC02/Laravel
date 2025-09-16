<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';
    public $timestamps = false; // 👈 Desactiva created_at y updated_at
    protected $fillable = [
        'producto_id', 'cantidad_vendida', 'precio_unitario', 'total', 'fecha'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'codigo');
    }
}
