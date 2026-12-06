<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
    ];

    public function gastos()
    {
        return $this->belongsToMany(
            Gasto::class,
            'categoria_gasto'
        );
    }
}

