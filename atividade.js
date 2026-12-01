function abrirModal() {
    document.getElementById('modal-atividade').style.display = 'flex';
}

function fecharModal() {
    document.getElementById('modal-atividade').style.display = 'none';
}

window.addEventListener('click', function(event) {

    const modal = document.getElementById('modal-atividade');

    if (event.target === modal) {
        fecharModal();
    }

});


// pesquisa e seleção de animal
const pesquisaAnimal = document.getElementById('pesquisa-animal');
const resultadosAnimais = document.getElementById('resultados-animais');
const idAnimalSelecionado = document.getElementById('fk_tb_animal_tb_id_animal');

if (pesquisaAnimal && resultadosAnimais && idAnimalSelecionado) {

    const opcoesAnimais = Array.from(
        resultadosAnimais.querySelectorAll('.opcao-animal')
    ); 

// mostra os resultados qnd digitar
   pesquisaAnimal.addEventListener('input', function () {
    idAnimalSelecionado.value = '';

    const termo = this.value.trim().toLowerCase();
    let encontrados = 0;

    opcoesAnimais.forEach(function (opcao) {
        const texto = opcao.dataset.text.toLowerCase();
        const corresponde = termo !== '' && texto.includes(termo);

        opcao.style.display = corresponde ? 'flex' : 'none';

        if (corresponde) {
            encontrados++;
        }
    });

    resultadosAnimais.style.display =
        (termo !== '' && encontrados > 0) ? 'block' : 'none';
});

    // Seleciona animal
    resultadosAnimais.addEventListener('click', function (event) {
        const opcao = event.target.closest('.opcao-animal');

        if (!opcao) return;

        idAnimalSelecionado.value = opcao.dataset.id;
        pesquisaAnimal.value = opcao.dataset.text;

        resultadosAnimais.style.display = 'none';
    });

    // fecha qnd clicafora
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.campo-pesquisa-animal')) {
resultadosAnimais.style.display = 'none';        }
    });

    // tem q ter um animal selecionado pra enviar o formu
    const formularioAtividade = pesquisaAnimal.closest('form');

    formularioAtividade.addEventListener('submit', function (event) {
        if (pesquisaAnimal.value.trim() !== '' && idAnimalSelecionado.value === '') {
            event.preventDefault();
            alert('Selecione um animal nos resultados da pesquisa.');
            pesquisaAnimal.focus();
        }
    });
}


// filtros da lista
const botoesFiltro = document.querySelectorAll('.filtro-atividade');
const itensTarefa = document.querySelectorAll('.tarefa-item');
const tituloFiltro = document.getElementById('titulo-filtro-atividades');
const contadorLista = document.getElementById('contador-lista');
const estadoFiltroVazio = document.getElementById('estado-filtro-vazio');

const nomesFiltros = {
    total: 'Todas as atividades',
    pendente: 'Atividades pendentes',
    concluida: 'Atividades concluídas'
};

function aplicarFiltroAtividades(filtro) {
    let exibidas = 0;

    itensTarefa.forEach(function (item) {
        const mostrar = filtro === 'total' || item.dataset.status === filtro;
        item.hidden = !mostrar;
        if (mostrar) exibidas++;
    });

    botoesFiltro.forEach(function (botao) {
        const ativo = botao.dataset.filtro === filtro;
        botao.classList.toggle('ativo', ativo);
        botao.setAttribute('aria-selected', ativo ? 'true' : 'false');
    });

    if (tituloFiltro) tituloFiltro.textContent = nomesFiltros[filtro] || nomesFiltros.total;
    if (contadorLista) contadorLista.textContent = exibidas + (exibidas === 1 ? ' atividade' : ' atividades');
    if (estadoFiltroVazio) estadoFiltroVazio.hidden = exibidas !== 0;
}

function atualizarFiltroNaUrl(filtro) {
    const url = new URL(window.location.href);
    url.searchParams.set('filtro', filtro);
    window.history.replaceState({}, '', url);

    // mantém o filtro ao trocar de mês

    document.querySelectorAll('.botoes-mes a').forEach(function (link) {
        const destino = new URL(link.href, window.location.origin);
        destino.searchParams.set('filtro', filtro);
        link.href = destino.pathname + destino.search;
    });
}

botoesFiltro.forEach(function (botao) {
    botao.addEventListener('click', function () {
        const filtro = botao.dataset.filtro;
        aplicarFiltroAtividades(filtro);
        atualizarFiltroNaUrl(filtro);
    });
});
aplicarFiltroAtividades(document.body.dataset.filtroInicial || 'total');
