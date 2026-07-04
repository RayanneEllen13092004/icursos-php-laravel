<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function updatePassword(Request $request)
    {
        $novaSenha = $request->input('nova_senha');
        $confirmacao = $request->input('confirmar_senha');

        if ($novaSenha !== $confirmacao) {
            return back()->with('erro', 'As senhas não coincidem!');
        }
        return back()->with('sucesso', 'Senha alterada com sucesso!');
    }
}