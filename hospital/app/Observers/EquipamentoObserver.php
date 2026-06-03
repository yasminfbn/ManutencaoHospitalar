<?php

namespace App\Observers;

use App\Models\Equipamento;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class EquipamentoObserver
{
    public function created(Equipamento $equipamento): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'criar',
            'modelo' => 'Equipamento',
            'id_modelo' => $equipamento->id,
            'descricao' => 'Equipamento criado',
        ]);
    }

    public function updated(Equipamento $equipamento): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'atualizar',
            'modelo' => 'Equipamento',
            'id_modelo' => $equipamento->id,
            'descricao' => 'Equipamento atualizado',
        ]);
    }

    public function deleted(Equipamento $equipamento): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'deletar',
            'modelo' => 'Equipamento',
            'id_modelo' => $equipamento->id,
            'descricao' => 'Equipamento deletado',
        ]);
    }

    public function restored(Equipamento $equipamento): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'restaurar',
            'modelo' => 'Equipamento',
            'id_modelo' => $equipamento->id,
            'descricao' => 'Equipamento restaurado',
        ]);
    }

    public function forceDeleted(Equipamento $equipamento): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'excluir_definitivo',
            'modelo' => 'Equipamento',
            'id_modelo' => $equipamento->id,
            'descricao' => 'Equipamento excluído permanentemente',
        ]);
    }
}