<?php

require_once 'funcoes.php';

exigir_login();

$prioridades = PRIORIDADES;

$erros = [];

$titulo = '';
$disciplina = '';
$data_entrega = '';
$prioridade = 'Média';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['titulo'])) {

        $titulo = trim($_POST['titulo']);

    } else {

        $titulo = '';

    }

    if (isset($_POST['disciplina'])) {

        $disciplina = trim($_POST['disciplina']);

    } else {

        $disciplina = '';

    }

    if (isset($_POST['data_entrega'])) {

        $data_entrega = trim($_POST['data_entrega']);

    } else {

        $data_entrega = '';

    }

    if (isset($_POST['prioridade'])) {

        $prioridade = $_POST['prioridade'];

    } else {

        $prioridade = '';

    }

    if ($titulo === '') {

        $erros[] = 'O título é obrigatório.';

    }

    elseif (mb_strlen($titulo) > 100) {

        $erros[] = 'O título pode ter no máximo 100 caracteres.';

    }

    if ($disciplina === '') {

        $erros[] = 'Informe a disciplina.';

    }

    $data_ok = false;

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_entrega) === 1) {

        $partes = explode('-', $data_entrega);

        $data_ok = checkdate(
            (int) $partes[1],
            (int) $partes[2],
            (int) $partes[0]
        );

    }

    if (!$data_ok) {

        $erros[] = 'A data de entrega é inválida.';

    }

    if (!in_array($prioridade, PRIORIDADES, true)) {

        $erros[] = 'Escolha uma prioridade válida (Baixa, Média ou Alta).';

    }

    if (empty($erros)) {

        $tarefas = ler_json(ARQUIVO_TAREFAS);

        $tarefas[] = [

            'id' => uniqid(),

            'usuario_id' => $_SESSION['usuario_id'],

            'titulo' => $titulo,
            'disciplina' => $disciplina,
            'data_entrega' => $data_entrega,
            'prioridade' => $prioridade,

            'status' => 'Pendente'

        ];

        salvar_json(ARQUIVO_TAREFAS, $tarefas);

        definir_flash('sucesso', 'Tarefa criada!');

        redirecionar('painel.php');

    }

}

$flash = pegar_flash();

require 'html/nova_tarefa-html.php';