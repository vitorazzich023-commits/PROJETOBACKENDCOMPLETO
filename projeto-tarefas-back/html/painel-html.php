<?php

    $classe_prioridade = [
        'Baixa' => 'prioridade-baixa',
        'Média' => 'prioridade-media',
        'Alta'  => 'prioridade-alta'
    ];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel | Tarefas de Estudo</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="tema-<?php echo tema_atual(); ?>">

    <?php
        require 'html/topo-html.php';
    ?>

    <main class="conteudo">

        <h1>Minhas tarefas</h1>

        <?php
            if (!empty($flash)) {
        ?>

                <div class="alerta alerta-<?php echo e($flash['tipo']); ?>">

                    <?php echo e($flash['mensagem']); ?>

                </div>

        <?php
            }
        ?>

        <div class="barra-acoes">

            <div class="filtro">

                <label for="filtro-status">Status</label>

                <select id="filtro-status">

                    <option value="">Todos</option>

                    <?php
                        foreach (STATUS as $s) {
                    ?>

                            <option value="<?php echo e($s); ?>"><?php echo e($s); ?></option>

                    <?php
                        }
                    ?>

                </select>

                <label for="filtro-prioridade">Prioridade</label>

                <select id="filtro-prioridade">

                    <option value="">Todas</option>

                    <?php
                        foreach (PRIORIDADES as $p) {
                    ?>

                            <option value="<?php echo e($p); ?>"><?php echo e($p); ?></option>

                    <?php
                        }
                    ?>

                </select>

                <label for="filtro-disciplina">Disciplina</label>

                <input
                    type="text"
                    id="filtro-disciplina"
                    placeholder="Buscar..."
                >

            </div>

            <a href="nova_tarefa.php" class="btn">Nova tarefa</a>

        </div>

        <?php
            if (empty($tarefas)) {
        ?>

                <p class="vazio">Você ainda não tem tarefas. Crie a primeira!</p>

        <?php
            } else {
        ?>

                <div class="lista-tarefas">

                    <?php
                        foreach ($tarefas as $t) {

                            if (isset($classe_prioridade[$t['prioridade']])) {
                                $classe_cor = $classe_prioridade[$t['prioridade']];
                            } else {
                                $classe_cor = '';
                            }

                            if ($t['status'] === 'Concluída') {
                                $classe_status = 'concluida';
                            } else {
                                $classe_status = '';
                            }

                            $data_formatada = date('d/m/Y', strtotime($t['data_entrega']));

                    ?>

                            <article
                                class="tarefa <?php echo $classe_cor; ?> <?php echo $classe_status; ?>"
                                data-status="<?php echo e($t['status']); ?>"
                                data-prioridade="<?php echo e($t['prioridade']); ?>"
                                data-disciplina="<?php echo e(mb_strtolower($t['disciplina'])); ?>"
                            >

                                <div>

                                    <h2><?php echo e($t['titulo']); ?></h2>

                                    <p>
                                        <?php echo e($t['disciplina']); ?>
                                        &middot; entrega em <?php echo $data_formatada; ?>
                                    </p>

                                    <p>
                                        Prioridade: <?php echo e($t['prioridade']); ?>
                                        &middot; <?php echo e($t['status']); ?>
                                    </p>

                                </div>

                                <div class="acoes">

                                    <?php
                                        if ($t['status'] === 'Pendente') {
                                    ?>

                                            <form action="concluir_tarefa.php" method="POST">

                                                <input type="hidden" name="id" value="<?php echo e($t['id']); ?>">

                                                <button type="submit" class="btn btn-concluir">
                                                    Concluir
                                                </button>

                                            </form>

                                    <?php
                                        }
                                    ?>

                                    <a
                                        href="editar_tarefa.php?id=<?php echo urlencode($t['id']); ?>"
                                        class="btn btn-secundario"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="excluir_tarefa.php"
                                        method="POST"
                                        onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?');"
                                    >

                                        <input type="hidden" name="id" value="<?php echo e($t['id']); ?>">

                                        <button type="submit" class="btn btn-excluir">
                                            Excluir
                                        </button>

                                    </form>

                                </div>

                            </article>

                    <?php
                        }
                    ?>

                </div>

                <p class="vazio oculto" id="sem-resultado">Nenhuma tarefa com esses filtros.</p>

        <?php
            }
        ?>

    </main>
    <script src="js/app.js"></script>

</body>
</html>