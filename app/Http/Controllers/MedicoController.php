<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{

    public function index()
    { {
            $Medico = Medico::create();
            return response()->json($Medico::all)('nome', 'especialidade', 'crm');
        }
    }
    public function store(Request $request)
    {
        $Medico = Medico::create([

            'nome_completo' => $request->nome_completo,
            'especialidade' => $request->especialidade,
            'crm' => $request->crm,
            'data_nascimento' => $request->data_nascimento,
            'cpf' => $request->cpf,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'horarios_disponivel' => $request->horario_disponivel
        ]);
        return response()->json($Medico);
    }
}
