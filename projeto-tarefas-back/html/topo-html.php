<?php

    $logado = isset($_SESSION['usuario_id']);

?>

<header class="topo">

    <?php

        if ($logado) {
            $link_logo = 'painel.php';
        } else {
            $link_logo = 'login.php';
        }

    ?>

    <a class="logo" href="<?php echo $link_logo; ?>">Tarefas de Estudo</a>

    <nav class="menu">

        <?php

            if ($logado) {

        ?>

                <span class="saudacao">Olá, <?php echo $_SESSION['usuario_nome']; ?></span>

        <?php

            }

        ?>

        <?php

            if (tema_atual() === 'escuro') {
                $texto_tema = 'Tema claro';
            } else {
                $texto_tema = 'Tema escuro';
            }

        ?>

        <a class="btn-tema" href="tema.php"><?php echo $texto_tema; ?></a>

        <?php

            if ($logado) {

        ?>

                <a class="btn-tema" href="logout.php">Sair</a>

        <?php

            }

        ?>

    </nav>

</header>