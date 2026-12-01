document.addEventListener("DOMContentLoaded", () => {

   
    // modal

    const modal = document.getElementById("modalAnimal");

    const abrir = document.getElementById("abrirModal");
    const abrirNovo = document.getElementById("abrirModalNovo");

    const fechar = document.getElementById("fecharModal");
    const cancelar = document.getElementById("cancelarModal");

    const titulo = document.getElementById("modalTitulo");
    const subtitulo = document.getElementById("modalSubtitulo");
    const btnSalvar = document.getElementById("btnSalvarModal");

function valor(id, valorCampo) {
    const campo = document.getElementById(id);

    if (campo) {
        campo.value = valorCampo || "";
    }
}

function abrirModal() {
    if (modal) {
        modal.style.display = "flex";
    }
}


// leiteeee
const modalLeite = document.getElementById("modalLeite");
const abrirModalLeite = document.getElementById("abrirModalLeite");
const fecharModalLeite = document.getElementById("fecharModalLeite");
const cancelarModalLeite = document.getElementById("cancelarModalLeite");

    // abrir modal

    if (abrir) {
        abrir.addEventListener("click", () => {
            if (modal) {
                modal.style.display = "flex";
            }
        });
    }

    // leiteeee
    if (abrirModalLeite) {
    abrirModalLeite.addEventListener("click", () => {
        if (modalLeite) {
            modalLeite.style.display = "flex";
        }
    });
}


    if (abrirNovo) {
        abrirNovo.addEventListener("click", () => {

            if (!modal) return;

            // título
            const titulo = document.getElementById("modalTitulo");
            if (titulo) {
                titulo.innerText = "Cadastrar Animal";
            }

            // subtítulo
            const subtitulo = document.getElementById("modalSubtitulo");
            if (subtitulo) {
                subtitulo.innerText =
                    "Cadastre um novo animal da propriedade.";
            }

            // botão
            const botaoSalvar =
                document.getElementById("btnSalvarModal");

            if (botaoSalvar) {
                botaoSalvar.innerText = "Salvar animal";
            }

            // limpa formulário
            const formulario = modal.querySelector("form");

            if (formulario) {
                formulario.reset();
            }

            // id vazio novo cadastro
            const id = document.getElementById("modal_id");

            if (id) {
                id.value = "";
            }

            modal.style.display = "flex";
        });
    }


    // fechar modal

    if (fechar) {
        fechar.addEventListener("click", () => {

            if (modal) {
                modal.style.display = "none";
            }

        });
    }
    
    // leiteeee
    if (fecharModalLeite) {
    fecharModalLeite.addEventListener("click", () => {
        if (modalLeite) {
            modalLeite.style.display = "none";
        }
    });
}


    if (cancelar) {
        cancelar.addEventListener("click", () => {

            if (modal) {
                modal.style.display = "none";
            }

        });
    }
    
    // leiteeee
    if (cancelarModalLeite) {
    cancelarModalLeite.addEventListener("click", () => {
        if (modalLeite) {
            modalLeite.style.display = "none";
        }
    });
}


    // clicar fora do modal
    if (modal) {

        modal.addEventListener("click", (e) => {

            if (e.target === modal) {
                modal.style.display = "none";
            }

        });

    }


    // apertar esc
    document.addEventListener("keydown", (e) => {

        if (e.key === "Escape") {

            if (modal) {
                modal.style.display = "none";
            }

        }

    });


// editar animal

document.querySelectorAll(".btnEditar").forEach(function (botao) {

    botao.addEventListener("click", function (e) {

        e.preventDefault();

        if (titulo) {
            titulo.innerText = "Editar Animal";
        }

        if (subtitulo) {
            subtitulo.innerText =
                "Altere os dados do animal selecionado.";
        }

        if (btnSalvar) {
            btnSalvar.innerText = "Salvar Alterações";
        }

        valor("modal_id", botao.dataset.id);
        valor("modal_brinco", botao.dataset.brinco);
        valor("modal_nome", botao.dataset.nome);
        valor("modal_categoria", botao.dataset.categoria);
        valor("modal_raca", botao.dataset.raca);
        valor("modal_dataNasci", botao.dataset.nascimento);
        valor("modal_dataInseminacao", botao.dataset.inseminacao);
        valor("modal_peso", botao.dataset.peso);
        valor("modal_situacao", botao.dataset.situacao);
        valor("modal_obs", botao.dataset.obs);

        abrirModal();
    });

});

// pesquisa de animais e filtros

const campoBusca = document.getElementById("buscarAnimal");
const limparBusca = document.getElementById("limparBusca");
const resultadosRebanho = document.getElementById("resultados-rebanho");

const resultadosAnimaisRebanho = document.querySelectorAll(
    ".resultado-rebanho"
);

const linhasTabela = document.querySelectorAll(".tabela tbody tr");

const filtroCategoria = document.getElementById("filtroCategoria");
const filtroSituacao = document.getElementById("filtroSituacao");

let animalSelecionadoId = null;


// aplicar filtros

function aplicarFiltrosRebanho() {

    const categoria = filtroCategoria?.value.toLowerCase() || "";
    const situacao = filtroSituacao?.value.toLowerCase() || "";

    linhasTabela.forEach(linha => {

        const id = linha.getAttribute("IdAnimal");

        const categoriaLinha =
            (linha.getAttribute("CategoriaAnimal") || "").toLowerCase();

        const situacaoLinha =
            (linha.getAttribute("SituacaoAnimal") || "").toLowerCase();

        const correspondeAnimal =
            !animalSelecionadoId || id === animalSelecionadoId;

        const correspondeCategoria =
            !categoria || categoriaLinha === categoria;

        const correspondeSituacao =
            !situacao || situacaoLinha === situacao;

        if (
            correspondeAnimal &&
            correspondeCategoria &&
            correspondeSituacao
        ) {
            linha.style.display = "";
        } else {
            linha.style.display = "none";
        }

    });

}


// mostrar e esconder botão de limpar

function atualizarBotaoLimpar() {

    if (!campoBusca || !limparBusca) return;

    limparBusca.hidden = campoBusca.value.trim() === "";

}


// digitar na busca

if (campoBusca && resultadosRebanho) {

    campoBusca.addEventListener("input", function () {

        const pesquisa = this.value.toLowerCase().trim();

        // ao digitar novamente, remove a seleção anterior
        animalSelecionadoId = null;

        aplicarFiltrosRebanho();
        atualizarBotaoLimpar();

        resultadosRebanho.style.display =
            pesquisa ? "block" : "none";

        resultadosAnimaisRebanho.forEach(animal => {

            const texto = animal.getAttribute("data-pesquisa") || "";

            animal.style.display =
                texto.includes(pesquisa) ? "block" : "none";

        });

    });


    // selecionar animal

    resultadosAnimaisRebanho.forEach(animal => {

        animal.addEventListener("click", function () {

            campoBusca.value = this.textContent.trim();

            animalSelecionadoId = this.getAttribute("data-id");

            resultadosRebanho.style.display = "none";

            atualizarBotaoLimpar();
            aplicarFiltrosRebanho();

        });

    });


    // limpar busca

    if (limparBusca) {

        limparBusca.addEventListener("click", function () {

            campoBusca.value = "";

            animalSelecionadoId = null;

            resultadosRebanho.style.display = "none";

            atualizarBotaoLimpar();
            aplicarFiltrosRebanho();

            campoBusca.focus();

        });

    }


    // abrir resultados ao clicar na busca

    campoBusca.addEventListener("focus", function () {

        const pesquisa = this.value.toLowerCase().trim();

        resultadosAnimaisRebanho.forEach(animal => {

            const texto = animal.getAttribute("data-pesquisa") || "";

            animal.style.display =
                texto.includes(pesquisa) ? "block" : "none";

        });

        if (pesquisa) {
            resultadosRebanho.style.display = "block";
        }

    });


    // fechar resultados ao clicar fora

    document.addEventListener("click", function (e) {

        if (!e.target.closest(".pesquisa-rebanho")) {
            resultadosRebanho.style.display = "none";
        }

    });

}


// filtro de categoria

if (filtroCategoria) {

    filtroCategoria.addEventListener("change", function () {

        aplicarFiltrosRebanho();

    });

}


// filtro de situação

if (filtroSituacao) {

    filtroSituacao.addEventListener("change", function () {

        aplicarFiltrosRebanho();

    });

}



    // abas do rebanho

    const abas =
        document.querySelectorAll(".aba");

    abas.forEach(aba => {

        aba.addEventListener("click", function () {

            // remove ativo das outras abas
            abas.forEach(a => {
                a.classList.remove("ativa");
            });

            // ativa a clicada
            this.classList.add("ativa");

            const filtro =
                this.getAttribute("data-filtro");

            const linhas =
                document.querySelectorAll("tbody tr");

            linhas.forEach(linha => {

                if (!filtro || filtro === "todos") {

                    linha.style.display = "";

                    return;

                }

                const texto =
                    linha.textContent.toLowerCase();

                if (texto.includes(filtro.toLowerCase())) {

                    linha.style.display = "";

                } else {

                    linha.style.display = "none";

                }

            });

        });

    });

});


// menus personalizados dos filtros

document.addEventListener("DOMContentLoaded", function () {

    const selects = [
        document.getElementById("filtroCategoria"),
        document.getElementById("filtroSituacao")
    ];

    selects.forEach(select => {

        if (!select || select.dataset.personalizado === "sim") return;

        select.dataset.personalizado = "sim";

        const container = document.createElement("div");
        container.className = "filtro-personalizado";

        select.parentNode.insertBefore(container, select);

        select.classList.add("select-original");
        container.appendChild(select);

        const botao = document.createElement("button");
        botao.type = "button";
        botao.className = "botao-filtro";

        const texto = document.createElement("span");
        const seta = document.createElement("i");
        seta.className = "fa-solid fa-chevron-down";

        botao.appendChild(texto);
        botao.appendChild(seta);

        const opcoes = document.createElement("div");
        opcoes.className = "opcoes-filtro";

        container.appendChild(botao);
        container.appendChild(opcoes);

        function atualizarMenu() {

            const selecionada = select.options[select.selectedIndex];

            texto.textContent = selecionada
                ? selecionada.textContent
                : "Selecionar";

            opcoes.innerHTML = "";

            Array.from(select.options).forEach(option => {

                const item = document.createElement("button");

                item.type = "button";
                item.className = "opcao-filtro";
                item.textContent = option.textContent;

                if (option.selected) {
                    item.classList.add("selecionada");
                }

                item.addEventListener("click", function () {

                    select.value = option.value;

                    select.dispatchEvent(
                        new Event("change", { bubbles: true })
                    );

                    container.classList.remove("aberto");

                    atualizarMenu();

                });

                opcoes.appendChild(item);

            });

        }

        botao.addEventListener("click", function () {

            document.querySelectorAll(".filtro-personalizado")
                .forEach(outro => {
                    if (outro !== container) {
                        outro.classList.remove("aberto");
                    }
                });

            container.classList.toggle("aberto");

        });

        select.addEventListener("change", atualizarMenu);

        atualizarMenu();

    });

    document.addEventListener("click", function (e) {

        if (!e.target.closest(".filtro-personalizado")) {

            document.querySelectorAll(".filtro-personalizado")
                .forEach(menu => menu.classList.remove("aberto"));

        }

    });

});