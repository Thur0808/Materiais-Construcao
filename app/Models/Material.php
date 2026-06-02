<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materiais'; 


    protected $fillable = ['title','text','image','categoria_id','cor', 'tamanho', 'estoque',  ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}