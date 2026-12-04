<?php

require_once 'funcoes.php';

exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirecionar('painel.php');

}

if (isset($_POST['id'])) {

    $id = $_POST['id'];

} else {

    $id = '';

}

if ($id === '') {

    definir_flash('erro', 'Não foi possível identificar a tarefa.');

    redirecionar('painel.php');

}

$tarefas = ler_json(ARQUIVO_TAREFAS);

$posicao = null;

foreach ($tarefas as $i => $tarefa) {

    if (
        isset($tarefa['id']) &&
        isset($tarefa['usuario_id'])
    ) {

        if (
            $tarefa['id'] === $id &&
            $tarefa['usuario_id'] === $_SESSION['usuario_id']
        ) {

            $posicao = $i;

            break;

        }

    }

}

if ($posicao === null) {

    definir_flash('erro', 'Tarefa não encontrada.');

    redirecionar('painel.php');

}

unset($tarefas[$posicao]);

$tarefas = array_values($tarefas);

salvar_json(ARQUIVO_TAREFAS, $tarefas);

definir_flash('sucesso', 'Tarefa excluída com sucesso.');

redirecionar('painel.php');