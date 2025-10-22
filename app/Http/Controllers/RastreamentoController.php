<?php

namespace App\Http\Controllers;

use App\Models\Frete;
use Illuminate\Http\Request;

class RastreamentoController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $codigoRastreio = $request->input('codigo_rastreio', '');

        $fretes = Frete::where('codigo_rastreio', $codigoRastreio)
            ->with('etapas')
            ->first();

            if(!$fretes){
                return redirect()->back()->with('error', 'Código de rastreio não encontrado');
            }

        //dd($fretes->etapas);
        return view('frete.rastreamento', [
            'frete' => $fretes
        ]);
    }
}
