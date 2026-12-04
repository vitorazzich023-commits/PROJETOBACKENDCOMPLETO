<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Tarefas de Estudo</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="tema-<?php echo tema_atual(); ?>">

    <?php
        require 'html/topo-html.php';
    ?>

    <main class="conteudo">

        <section class="cartao cartao-estreito">

            <h1>Entrar</h1>

            <?php
                if (!empty($flash)) {
            ?>

                    <div class="alerta alerta-<?php echo htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8'); ?>">

                        <?php
                            echo htmlspecialchars($flash['mensagem'], ENT_QUOTES, 'UTF-8');
                        ?>

                    </div>

            <?php
                }
            ?>

            <?php
                if (!empty($erros)) {
            ?>

                    <div class="alerta alerta-erro">

                        <ul>

                            <?php
                                foreach ($erros as $erro) {
                            ?>

                                    <li>

                                        <?php
                                            echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8');
                                        ?>

                                    </li>

                            <?php
                                }
                            ?>

                        </ul>

                    </div>

            <?php
                }
            ?>

            <form
                method="POST"
                action="login.php"
                class="formulario"
                novalidate
            >

                <label for="email">E-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                >

                <label for="senha">Senha</label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                >

                <button type="submit" class="btn">
                    Entrar
                </button>

            </form>

            <p>
                Não tem conta?
                <a href="cadastro.php">Cadastre-se</a>
            </p>

        </section>

    </main>

    <script src="js/app.js"></script>

</body>
</html>