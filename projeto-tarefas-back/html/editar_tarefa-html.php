
<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar tarefa | Tarefas de Estudo</title>
    <link rel="stylesheet" href="css/style.css">

</head>


<?php

    // Pega o tema atual (claro ou escuro).
    $tema = tema_atual();

?>

<body class="tema-<?php echo $tema; ?>">

    <?php

        require 'html/topo-html.php';

    ?>


    <main class="conteudo">

        <section class="cartao cartao-estreito">

            <h1>Editar tarefa</h1>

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
                action="editar_tarefa.php?id=<?php echo urlencode($id); ?>"
                class="formulario"
                novalidate
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                >

                <label for="titulo">Título</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?>"
                >
                <small class="contador" id="contador-titulo"></small>


                <label for="disciplina">Disciplina</label>
                <input
                    type="text"
                    id="disciplina"
                    name="disciplina"
                    value="<?php echo htmlspecialchars($disciplina, ENT_QUOTES, 'UTF-8'); ?>"
                >

                <label for="data_entrega">Data de entrega</label>

                <input
                    type="date"
                    id="data_entrega"
                    name="data_entrega"
                    value="<?php echo htmlspecialchars($data_entrega, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <label for="prioridade">Prioridade</label>

                <select id="prioridade" name="prioridade">

                    <?php
                        foreach ($prioridades as $p) {
                        
                            if ($p === $prioridade) {
                                $selecionado = "selected";
                            } else {
                                $selecionado = "";
                            }

                    ?>

                            <option
                                value="<?php echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo $selecionado; ?>
                            >

                                <?php
                                    echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8');
                                ?>
                            </option>
                    <?php
                        }
                    ?>
                </select>


                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php
                        foreach ($status_lista as $s) {

                            if ($s === $status) {
                                $selecionado = "selected";
                            } else {
                                $selecionado = "";
                            }
                    ?>

                            <option
                                value="<?php echo htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo $selecionado; ?>
                            >
                                <?php
                                    echo htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
                                ?>
                            </option>
                    <?php
                        }
                    ?>
                </select>


                <button type="submit" class="btn">
                    Salvar alterações
                </button>

                <a href="painel.php" class="btn btn-secundario">
                    Cancelar
                </a>

            </form>

        </section>

    </main>

    <script src="js/app.js"></script>

</body>
</html>
