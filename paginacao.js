document.addEventListener("DOMContentLoaded", function () {
    const tabela = document.querySelector(".tabela table");
    const corpo = tabela?.querySelector("tbody");
    const anterior = document.getElementById("paginaAnterior");
    const proxima = document.getElementById("paginaProxima");
    const info = document.getElementById("infoPagina");
    const paginacao = document.querySelector(".paginacao-rebanho");

    if (!corpo || !anterior || !proxima || !info || !paginacao) return;

    const linhas = Array.from(corpo.querySelectorAll("tr"));
    let paginaAtual = 1;
    let animaisPorPagina = 3;

    function calcularAnimaisPorPagina() {
    const primeiraLinha = linhas.find(
        linha => linha.style.display !== "none"
    );

    if (!primeiraLinha) {
        animaisPorPagina = 1;
        return;
    }

    // p medir a altura de uma linha
    const estavaOculta = primeiraLinha.classList.contains("pagina-oculta");
    primeiraLinha.classList.remove("pagina-oculta");

    const alturaLinha = primeiraLinha.getBoundingClientRect().height || 80;

    if (estavaOculta) {
        primeiraLinha.classList.add("pagina-oculta");
    }

    // p calculaer o espaço desde o início da tabela até o fim da tela
    const topoTabela = tabela.getBoundingClientRect().top;
    const alturaCabecalho = tabela.querySelector("thead")?.getBoundingClientRect().height || 50;
    const alturaPaginacao = 60;
    const margemSeguranca = 30;

    const espacoDisponivel =
        window.innerHeight - topoTabela - alturaCabecalho
        - alturaPaginacao - margemSeguranca;

    animaisPorPagina = Math.max(
        1,
        Math.floor(espacoDisponivel / alturaLinha)
    );
}

    function atualizarPagina() {
        const visiveis = linhas.filter(
            linha => linha.style.display !== "none"
        );

        const totalPaginas = Math.max(
            1,
            Math.ceil(visiveis.length / animaisPorPagina)
        );

        paginaAtual = Math.min(paginaAtual, totalPaginas);

        linhas.forEach(linha => linha.classList.add("pagina-oculta"));

        const inicio = (paginaAtual - 1) * animaisPorPagina;

        visiveis.slice(inicio, inicio + animaisPorPagina).forEach(linha => {
            linha.classList.remove("pagina-oculta");
        });

        info.textContent = `Página ${paginaAtual} de ${totalPaginas}`;
        anterior.disabled = paginaAtual === 1;
        proxima.disabled = paginaAtual === totalPaginas;
    }

    anterior.addEventListener("click", function () {
        if (paginaAtual > 1) {
            paginaAtual--;
            atualizarPagina();
        }
    });

    proxima.addEventListener("click", function () {
        paginaAtual++;
        atualizarPagina();
    });

    function recalcular() {
        calcularAnimaisPorPagina();
        paginaAtual = 1;
        atualizarPagina();
    }

    window.addEventListener("resize", recalcular);

    // mudanças de visibilidade feitas pelos filtros
    const observador = new MutationObserver(function () {
        paginaAtual = 1;
        atualizarPagina();
    });

    linhas.forEach(linha => {
        observador.observe(linha, {
            attributes: true,
            attributeFilter: ["style"]
        });
    });

    recalcular();
});