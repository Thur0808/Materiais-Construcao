<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias'; 

    protected $fillable = ['name', 'tipo', 'aplicação'];

    public function materiais()
    {
        return $this->hasMany(Material::class, 'categoria_id');
    }
}

