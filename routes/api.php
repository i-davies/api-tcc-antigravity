<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Saúde Virtual
|--------------------------------------------------------------------------
|
| Aqui definimos as rotas da nossa API para o TCC.
|
*/

// 1. Rota de Status (Verifica se a API está online)
Route::get('/status', function () {
    return response()->json([
        'status' => 'online',
        'mensagem' => 'API do Sistema Saúde Virtual está operando corretamente.',
        'versao' => '1.0.0',
        'ambiente' => config('app.env')
    ]);
});

// 2. Rota de Unidades (Lista postos de saúde/UBS)
Route::get('/unidades', function () {
    return response()->json([
        'sucesso' => true,
        'dados' => [
            [
                'id' => 1,
                'nome' => 'UBS Central Jacupiranga',
                'endereco' => 'Rua Principal, 100 - Centro',
                'telefone' => '(13) 3864-1000'
            ],
            [
                'id' => 2,
                'nome' => 'Posto de Saúde Vila Nova',
                'endereco' => 'Av. das Flores, 500 - Vila Nova',
                'telefone' => '(13) 3864-2000'
            ]
        ]
    ]);
});

// 3. Rota de Especialidades (Lista o que pode ser agendado)
Route::get('/especialidades', function () {
    return response()->json([
        'sucesso' => true,
        'especialidades' => [
            ['id' => 1, 'nome' => 'Clínico Geral', 'descricao' => 'Atendimento médico básico e encaminhamentos.'],
            ['id' => 2, 'nome' => 'Odontologia', 'descricao' => 'Saúde bucal e tratamentos dentários.'],
            ['id' => 3, 'nome' => 'Pediatria', 'descricao' => 'Atendimento especializado para crianças.'],
            ['id' => 4, 'nome' => 'Vacinação', 'descricao' => 'Aplicação de doses conforme calendário vacinal.']
        ]
    ]);
});

// 4. Rota de Agendamentos (Simulação de um agendamento confirmado)
Route::get('/agendamentos/exemplo', function () {
    return response()->json([
        'mensagem' => 'Este é um exemplo de como os dados de um agendamento serão retornados.',
        'exemplo' => [
            'id_agendamento' => 101,
            'paciente' => 'Usuário de Teste',
            'unidade' => 'UBS Central Jacupiranga',
            'especialidade' => 'Clínico Geral',
            'data' => '2026-05-20',
            'hora' => '14:30',
            'status' => 'Confirmado'
        ]
    ]);
});
