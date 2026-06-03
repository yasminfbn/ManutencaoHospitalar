<?php

namespace App\Observers;

use App\Models\Manutencao;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class ManutencaoObserver
{
    public function created(Manutencao $manutencao): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'criar',
            'modelo' => 'Manutencao',
            'id_modelo' => $manutencao->id,
            'descricao' => 'Manutenção criada',
        ]);
    }

    public function updated(Manutencao $manutencao): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'atualizar',
            'modelo' => 'Manutencao',
            'id_modelo' => $manutencao->id,
            'descricao' => 'Manutenção atualizada',
        ]);
    }

    public function deleted(Manutencao $manutencao): void
    {
        Log::create([
            'usuario_id' => Auth::id(),
            'acao' => 'deletar',
            'modelo' => 'Manutencao',
            'id_modelo' => $manutencao->id,
            'descricao' => 'Manutenção deletada',
        ]);
    }
}