<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Manutencao;

class Equipamento extends Model
{
    protected $fillable = [
        'nome', 'codigo', 'fabricante', 'quantidade', 'preco'
    ];

    public function manutencao(){
        return $this -> hasMany(Manuntecao::class);
    }
}
