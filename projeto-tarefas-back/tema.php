<?php

require_once 'funcoes.php';

if (tema_atual() === 'escuro') {

    $novo = 'claro';

} else {

    $novo = 'escuro';

}

setcookie('tema', $novo, [
    'expires'  => time() + 60 * 60 * 24 * 30,
    'path'     => '/',
    'samesite' => 'Lax',
]);

if (isset($_SESSION['usuario_id'])) {

    $volta = 'painel.php';

} else {

    $volta = 'login.php';

}

if (isset($_SERVER['HTTP_REFERER'])) {

    $referer = $_SERVER['HTTP_REFERER'];

} else {

    $referer = '';

}

if ($referer !== '' && parse_url($referer, PHP_URL_HOST) === ($_SERVER['SERVER_NAME'] ?? '')) {

    $volta = $referer;

}

redirecionar($volta);