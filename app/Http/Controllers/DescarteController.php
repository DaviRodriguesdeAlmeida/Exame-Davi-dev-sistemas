<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PontoColeta;

class DescarteController extends Controller
{
    public function store(Request $request, PontoColeta $ponto)
    {
        if(!$ponto->ativo){
            return back()->withInput()->withErrors(['ponto' => 'Este ponto de coleta está inativo e não aceita descartes.']);
        }

        $dados = $request->validate([
            'cidadao_nome' => 'required|string|max:100',
            'peso_kg' => 'required|numeric|gt:0',
        ]);

        $ponto->descartes()->create($dados);

        return redirect()->route('pontos.index');
    }
}
