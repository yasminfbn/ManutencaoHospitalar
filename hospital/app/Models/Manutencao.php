<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Equipamento;

class Manutencao extends Model
{
    protected $fillable = [
        'codigo', 'tipo', 
        'data_manutencao', 'data_preventiva', 'localizacao', 'status_operacional'
    ];

    public function esquipamentos(){
        return $this -> belongsTo(Equipamento::class);
    }
}
