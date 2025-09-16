<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\CurriculoEnviadoMail;
use App\Models\Curriculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CurriculoController extends Controller
{
    public function index() {
        return view ('curriculos.create');
    }

    public function store(Request $request) {
        $validacoes = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefone' => 'required|string|max:20',
            'cargo_desejado' => 'required|string|max:255',
            'escolaridade' => 'required|string|max:255',
            'observacoes' => 'nullable|string|max:1000', 
            'arquivo' => 'required|file|mimes:doc,docx,pdf|max:1024', 
        ]);

        $curriculo = Curriculo::create($validacoes + [
            'arquivo' => $request->file('arquivo')->store('curriculos', 'public'),
            'ip' => $request->ip(),
            'data_envio' => now(),
        ]);
        
        //Mail::to($request->email)->send(new CurriculoEnviadoMail($curriculo));

        return redirect()->route('curriculos.index')
            ->with('success', 'Currículo enviado com sucesso!');
    }
}
