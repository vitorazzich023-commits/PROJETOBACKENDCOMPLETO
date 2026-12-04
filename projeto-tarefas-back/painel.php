<?php

require_once 'funcoes.php';

exigir_login();

$tarefas = [];

foreach (ler_json(ARQUIVO_TAREFAS) as $tarefa) {

    if ($tarefa['usuario_id'] === $_SESSION['usuario_id']) {

        $tarefas[] = $tarefa;

    }

}

usort($tarefas, function ($a, $b) {

    return strcmp($a['data_entrega'], $b['data_entrega']);

});

$flash = pegar_flash();

require 'html/painel-html.php';