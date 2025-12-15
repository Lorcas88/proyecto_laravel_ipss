<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;
    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'estado',
        'responsable',
        'monto',
        'created_by',
    ];

    protected $hidden = [
        // 'id',
        'created_by',
    ];

    public $timestamps = false;

    // Relación con usuario creador
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
