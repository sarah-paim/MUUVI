<?php
include_once('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="stylerelatorios.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include_once('menu.php'); ?>

<main class="conteudo-relatorios">
    <header class="cabecalho-relatorios">
        <div>
            <h1>Relatórios</h1>
            <p>Consulte os dados da sua propriedade e gere relatórios em PDF.</p>
        </div>
    </header>

    <section class="cartao-relatorios">
        <div class="titulo-cartao-relatorios">
            <h2>Gerar relatório</h2>
            <p>Escolha o tipo de relatório e, se desejar, filtre por período ou animal.</p>
        </div>

<form action="gerar_relatorio.php" method="POST">

    <div class="formulario-relatorios">
    <div class="campo-relatorio">
        <label for="tipoRelatorio">Tipo de relatório</label>

        <select
            name="tipo_relatorio"
            id="tipoRelatorio"
            required
        >

            <option value="">
                Selecione
            </option>

            <option value="leite">
                Produção de leite
            </option>

            <option value="rebanho">
                Rebanho
            </option>

            <option value="medico">
                Relatório Médico
            </option>

        </select>

    </div>

    <div class="campo-relatorio">
        <label for="dataInicioRelatorio">Data inicial</label>

        <input
            type="date"
            name="data_inicio"
            id="dataInicioRelatorio"
        >

    </div>

    <div class="campo-relatorio">
        <label for="dataFinalRelatorio">Data final</label>

        <input
            type="date"
            name="data_final"
            id="dataFinalRelatorio"
        >

    </div>

    <div class="campo-relatorio campo-relatorio-animal">
        <label for="buscarAnimalRelatorio">Animal <span>(opcional)</span></label>

        <div class="pesquisa-animal-relatorio">

            <input
                type="text"
                id="buscarAnimalRelatorio"
                placeholder="Pesquisar animal..."
                autocomplete="off"
                aria-label="Pesquisar animal por nome ou brinco"
                aria-expanded="false"
            >

            <input
                type="hidden"
                name="id_animal"
                id="idAnimalSelecionado"
            >

            <div
                id="resultadoAnimaisRelatorio"
                class="resultado-animais-relatorio"
                role="list"
            >

                <button
                    type="button"
                    class="resultado-animal-relatorio"
                    data-id=""
                    data-pesquisa="todos os animais"
                >
                    Todos os animais
                </button>

                <?php

                $sqlAnimais = "
                SELECT
                    tb_id_animal,
                    tb_nome_animal,
                    tb_brinco_animal
                FROM tb_animal
                ORDER BY tb_nome_animal
                ";

                $resultadoAnimais =
                    mysqli_query(
                        $conexao,
                        $sqlAnimais
                    );

                while (
                    $animal =
                    mysqli_fetch_assoc(
                        $resultadoAnimais
                    )
                ) {

                    $textoPesquisa =
                        $animal['tb_nome_animal']
                        . ' '
                        . $animal['tb_brinco_animal'];

                ?>

                <button
                    type="button"
                    class="resultado-animal-relatorio"
                    data-id="<?= (int) $animal['tb_id_animal']; ?>"
                    data-pesquisa="<?= htmlspecialchars($textoPesquisa, ENT_QUOTES, 'UTF-8'); ?>"
                >

                    <?= htmlspecialchars($animal['tb_nome_animal'], ENT_QUOTES, 'UTF-8'); ?>

                    -

                    Brinco

                    <?= htmlspecialchars($animal['tb_brinco_animal'], ENT_QUOTES, 'UTF-8'); ?>

                </button>

                <?php } ?>

                <div id="semAnimaisRelatorio" hidden>
                    Nenhum animal encontrado.
                </div>

            </div>

        </div>

    </div>

    <div class="acoes-relatorio">
        <button type="submit" class="botao-gerar-relatorio">
            Gerar relatório
        </button>
    </div>
    </div>

</form>
</section>
</main>

<script>
const buscaAnimalRelatorio = document.getElementById('buscarAnimalRelatorio');
const idAnimalRelatorio = document.getElementById('idAnimalSelecionado');
const resultadosRelatorio = document.getElementById('resultadoAnimaisRelatorio');
const semAnimaisRelatorio = document.getElementById('semAnimaisRelatorio');
const opcoesAnimalRelatorio = Array.from(
    resultadosRelatorio.querySelectorAll('.resultado-animal-relatorio')
);
let selecaoAnimalRelatorioConfirmada = false;

function filtrarAnimaisRelatorio() {
    const termo = buscaAnimalRelatorio.value.trim().toLocaleLowerCase();
    let encontrados = 0;

    opcoesAnimalRelatorio.forEach(function (opcao) {
        const corresponde = opcao.dataset.pesquisa
            .toLocaleLowerCase()
            .includes(termo);

        opcao.hidden = !corresponde;

        if (corresponde) {
            encontrados++;
        }
    });

    semAnimaisRelatorio.hidden = encontrados > 0;
}

buscaAnimalRelatorio.addEventListener('focus', function () {
    filtrarAnimaisRelatorio();
    resultadosRelatorio.style.display = 'block';
    buscaAnimalRelatorio.setAttribute('aria-expanded', 'true');
});

buscaAnimalRelatorio.addEventListener('input', function () {
    idAnimalRelatorio.value = '';
    selecaoAnimalRelatorioConfirmada = false;
    filtrarAnimaisRelatorio();
    resultadosRelatorio.style.display = 'block';
    buscaAnimalRelatorio.setAttribute('aria-expanded', 'true');
});

resultadosRelatorio.addEventListener('click', function (event) {
    const opcao = event.target.closest('.resultado-animal-relatorio');

    if (!opcao) {
        return;
    }

    idAnimalRelatorio.value = opcao.dataset.id;
    buscaAnimalRelatorio.value = opcao.textContent.trim();
    selecaoAnimalRelatorioConfirmada = true;
    resultadosRelatorio.style.display = 'none';
    buscaAnimalRelatorio.setAttribute('aria-expanded', 'false');
});

document.addEventListener('click', function (event) {
    if (!event.target.closest('.pesquisa-animal-relatorio')) {
        resultadosRelatorio.style.display = 'none';
        buscaAnimalRelatorio.setAttribute('aria-expanded', 'false');
    }
});

buscaAnimalRelatorio.form.addEventListener('submit', function (event) {
    if (
        buscaAnimalRelatorio.value.trim() !== '' &&
        idAnimalRelatorio.value === '' &&
        !selecaoAnimalRelatorioConfirmada
    ) {
        event.preventDefault();
        alert('Selecione um animal nos resultados ou escolha “Todos os animais”.');
        buscaAnimalRelatorio.focus();
    }
});
</script>

</body>
</html>