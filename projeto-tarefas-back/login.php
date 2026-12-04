<?php

require_once 'funcoes.php';

if (isset($_SESSION['usuario_id'])) {

    redirecionar('painel.php');

}

$erros = [];

$email = '';

$senha = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['email'])) {

        $email = trim($_POST['email']);

    } else {

        $email = '';

    }

    if (isset($_POST['senha'])) {

        $senha = $_POST['senha'];

    } else {

        $senha = '';

    }

    $encontrado = null;

    foreach (ler_json(ARQUIVO_USUARIOS) as $usuario) {

        if (strtolower($usuario['email']) === strtolower($email)) {

            $encontrado = $usuario;

            break;

        }

    }

    if ($encontrado !== null && password_verify($senha, $encontrado['senha'])) {

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $encontrado['id'];

        $_SESSION['usuario_nome'] = $encontrado['nome'];

        redirecionar('painel.php');

    }

    $erros[] = 'E-mail ou senha incorretos.';

}

$flash = pegar_flash();

require 'html/login-html.php';