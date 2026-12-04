// =====================================================
// 1. INICIAR TUDO QUANDO A PÁGINA CARREGAR
// =====================================================

// DOMContentLoaded é um evento do navegador.
// Ele acontece quando o HTML terminou de carregar.
// Só depois disso podemos procurar os elementos da página.
//
// As três funções abaixo são chamadas em todas as páginas.
// Cada uma verifica se os elementos dela existem
// e, se não existirem, simplesmente não faz nada.

document.addEventListener('DOMContentLoaded', function () {

    contadorTitulo();

    esconderAlertas();

    filtrarTarefas();

});



// =====================================================
// 2. CONTADOR DE CARACTERES DO TÍTULO
// =====================================================

// Mostra "12/100" embaixo do campo título,
// atualizando conforme a pessoa digita.
// Usado nas páginas de nova tarefa e editar tarefa.

function contadorTitulo() {

    // Procura o campo de título e o texto do contador pelo id.
    var campo = document.getElementById('titulo');
    var contador = document.getElementById('contador-titulo');


    // Se algum dos dois não existir (ex.: página de login),
    // return encerra a função aqui.
    if (!campo || !contador) {
        return;
    }


    // Função que calcula e mostra a quantidade de caracteres.
    function atualizar() {

        // length é a quantidade de caracteres do texto.
        var total = campo.value.length;

        // Escreve o resultado no contador. Exemplo: 12/100
        contador.textContent = total + '/100';

        // Adiciona a classe de alerta (texto vermelho) se passou de 100.
        // toggle(classe, condição): adiciona se for true, remove se for false.
        contador.classList.toggle('contador-excedido', total > 100);

    }


    // Mostra o valor assim que a página abre
    // (importante na tela de editar, que já vem com título).
    atualizar();

    // Atualiza a cada letra digitada ou apagada.
    campo.addEventListener('input', atualizar);

}



// =====================================================
// 3. ESCONDER MENSAGENS DE SUCESSO
// =====================================================

// As mensagens verdes (ex.: "Tarefa criada!") somem sozinhas
// depois de 4 segundos. As de erro continuam na tela.

function esconderAlertas() {

    // Pega todos os elementos com a classe alerta-sucesso.
    var alertas = document.querySelectorAll('.alerta-sucesso');


    // Repete para cada mensagem encontrada.
    alertas.forEach(function (alerta) {

        // setTimeout executa o código depois de um tempo.
        // 4000 milissegundos = 4 segundos.
        setTimeout(function () {

            // A classe "oculto" tem display: none no CSS.
            alerta.classList.add('oculto');

        }, 4000);

    });

}



// =====================================================
// 4. FILTRAR AS TAREFAS NO PAINEL
// =====================================================

// Esconde e mostra as tarefas conforme os filtros escolhidos.
// Tudo acontece no navegador, sem recarregar a página
// e sem usar PHP.

function filtrarTarefas() {

    // Procura os três filtros do painel.
    var selStatus = document.getElementById('filtro-status');
    var selPrioridade = document.getElementById('filtro-prioridade');
    var busca = document.getElementById('filtro-disciplina');


    // Se não estivermos no painel, esses elementos não existem.
    if (!selStatus || !selPrioridade || !busca) {
        return;
    }


    // Pega todos os cartões de tarefa da página.
    var tarefas = document.querySelectorAll('.tarefa');

    // Pega o aviso "Nenhuma tarefa com esses filtros."
    var aviso = document.getElementById('sem-resultado');


    // Função que aplica os filtros em todas as tarefas.
    function aplicar() {

        // Lê o que a pessoa escolheu em cada filtro.
        var status = selStatus.value;
        var prioridade = selPrioridade.value;

        // trim() tira espaços das pontas.
        // toLowerCase() deixa em minúsculas, para a busca
        // não diferenciar maiúsculas de minúsculas.
        var texto = busca.value.trim().toLowerCase();

        // Conta quantas tarefas continuam visíveis.
        var visiveis = 0;


        // Repete para cada tarefa.
        tarefas.forEach(function (tarefa) {

            // dataset lê os atributos data-... que o PHP colocou no HTML.
            //
            // A tarefa só fica visível se passar nos TRÊS testes:
            // 1. status vazio (Todos) OU igual ao da tarefa;
            // 2. prioridade vazia (Todas) OU igual à da tarefa;
            // 3. a disciplina contém o texto digitado.
            //
            // && significa "e" (todas as condições precisam ser verdadeiras).
            // || significa "ou". indexOf devolve -1 quando não encontra.

            var ok = (status === '' || tarefa.dataset.status === status)
                  && (prioridade === '' || tarefa.dataset.prioridade === prioridade)
                  && tarefa.dataset.disciplina.indexOf(texto) !== -1;


            // Se passou nos testes, display vazio (volta ao normal).
            // Se não passou, display none (esconde).
            if (ok) {
                tarefa.style.display = '';
                visiveis++;
            } else {
                tarefa.style.display = 'none';
            }

        });


        // Mostra o aviso "Nenhuma tarefa..." só quando não sobrou nenhuma.
        if (aviso) {
            aviso.classList.toggle('oculto', visiveis > 0);
        }

    }


    // Chama aplicar() sempre que a pessoa mexer em algum filtro.
    // 'change' acontece ao escolher uma opção na lista.
    // 'input' acontece a cada letra digitada.
    selStatus.addEventListener('change', aplicar);
    selPrioridade.addEventListener('change', aplicar);
    busca.addEventListener('input', aplicar);

}
