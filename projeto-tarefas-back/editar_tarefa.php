<?php

require_once 'funcoes.php';

exigir_login();

if (isset($_GET['id'])) {

    $id = $_GET['id'];

} 
elseif (isset($_POST['id'])) {

    $id = $_POST['id'];

} 
else {

    $id = '';

}

$tarefas = ler_json(ARQUIVO_TAREFAS);

$posicao = null;

foreach ($tarefas as $i => $t) {

    if (
        isset($t['id']) &&
        isset($t['usuario_id']) &&
        $t['id'] === $id &&
        $t['usuario_id'] === $_SESSION['usuario_id']
    ) {

        $posicao = $i;

        break;

    }

}

if ($posicao === null) {

    definir_flash('erro', 'Tarefa não encontrada.');

    redirecionar('painel.php');

}

$prioridades = PRIORIDADES;

$status_lista = STATUS;

$erros = [];

$titulo = $tarefas[$posicao]['titulo'];

$disciplina = $tarefas[$posicao]['disciplina'];

$data_entrega = $tarefas[$posicao]['data_entrega'];

$prioridade = $tarefas[$posicao]['prioridade'];

$status = $tarefas[$posicao]['status'];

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

    if (isset($_POST['status'])) {

        $status = $_POST['status'];

    } else {

        $status = '';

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

    if (!in_array($status, $status_lista, true)) {

        $erros[] = 'Escolha um status válido.';

    }

    if (empty($erros)) {

        $tarefas[$posicao]['titulo'] = $titulo;

        $tarefas[$posicao]['disciplina'] = $disciplina;

        $tarefas[$posicao]['data_entrega'] = $data_entrega;

        $tarefas[$posicao]['prioridade'] = $prioridade;

        $tarefas[$posicao]['status'] = $status;

        salvar_json(ARQUIVO_TAREFAS, $tarefas);

        definir_flash('sucesso', 'Tarefa atualizada!');

        redirecionar('painel.php');

    }

}

$flash = pegar_flash();

require 'html/editar_tarefa-html.php';