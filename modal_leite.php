<?php
include_once('conexao.php');
?>

<link rel="stylesheet" href="styleModal_leite.css">

<div id="modalLeite" class="modal">

    <div class="modal-conteudo">

        <div class="modal-header">

            <div>
                <h2>Registrar Leite</h2>

                <p>
                    Registre a produção diária de leite.
                </p>
            </div>

            <span
                id="fecharModalLeite"
                class="fechar"
            >
                &times;
            </span>

        </div>

        <form
            action="cadastrar_leite.php"
            method="POST"
            class="form-grid"
        >

            <div class="campo full campo-pesquisa-vaca">

                <label class="required">
                    Vaca
                </label>

                <input
                    type="text"
                    id="pesquisa-vaca"
                    placeholder="Pesquise pelo nome ou brinco..."
                    autocomplete="off"
                >

                <input
                    type="hidden"
                    id="id_animal"
                    name="id_animal"
                    required
                >

                <div id="resultados-vacas">

                    <?php

                    $sql = "
                    SELECT
                        tb_id_animal,
                        tb_nome_animal,
                        tb_brinco_animal
                    FROM tb_animal
                    ORDER BY tb_brinco_animal
                    ";

                    $resultado =
                        mysqli_query(
                            $conexao,
                            $sql
                        );

                    while (
                        $animal =
                        mysqli_fetch_assoc(
                            $resultado
                        )
                    ) {
                    ?>

                        <div
                            class="resultado-vaca"
                            data-id="<?= $animal['tb_id_animal']; ?>"
                            data-pesquisa="<?= strtolower($animal['tb_brinco_animal'] . ' ' . $animal['tb_nome_animal']); ?>"
                        >

                            <?= $animal['tb_brinco_animal']; ?>
                            -
                            <?= $animal['tb_nome_animal']; ?>

                        </div>

                    <?php } ?>

                </div>

            </div>

            <div class="campo">

                <label class="required">
                    Quantidade (L)
                </label>

                <input
                    type="number"
                    name="qnt_leite"
                    step="0.01"
                    min="0"
                    required
                >

            </div>

            <div class="campo">

                <label class="required">
                    Data da coleta
                </label>

                <input
                    type="date"
                    name="data_coleta"
                    value="<?= date('Y-m-d'); ?>"
                    required
                >

            </div>

            <div class="campo full">

                <label>
                    Observação
                </label>

                <input
                    type="text"
                    name="obs_leite"
                >

            </div>

            <div class="acoes full">

                <button
                    type="button"
                    id="cancelarModalLeite"
                    class="btn-cancelar"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="btn-salvar"
                >
                    Salvar produção
                </button>

            </div>

        </form>

    </div>

</div>

<script>

const pesquisaVaca =
    document.getElementById(
        "pesquisa-vaca"
    );

const resultadosVacas =
    document.getElementById(
        "resultados-vacas"
    );

const animalSelecionado =
    document.getElementById(
        "id_animal"
    );

const vacas =
    document.querySelectorAll(
        ".resultado-vaca"
    );

if (pesquisaVaca) {

    pesquisaVaca.addEventListener(
        "focus",
        function () {

            resultadosVacas.style.display =
                "block";

        }
    );

    pesquisaVaca.addEventListener(
        "input",
        function () {

            const pesquisa =
                this.value
                    .toLowerCase()
                    .trim();

            resultadosVacas.style.display =
                "block";

            vacas.forEach(
                function (vaca) {

                    const texto =
                        vaca.getAttribute(
                            "data-pesquisa"
                        );

                    if (
                        texto.includes(
                            pesquisa
                        )
                    ) {

                        vaca.style.display =
                            "block";

                    } else {

                        vaca.style.display =
                            "none";

                    }

                }
            );

        }
    );

}

vacas.forEach(function (vaca) {

    vaca.addEventListener(
        "click",
        function () {

            animalSelecionado.value =
                this.getAttribute(
                    "data-id"
                );

            pesquisaVaca.value =
                this.textContent.trim();

            resultadosVacas.style.display =
                "none";

        }
    );

});

document.addEventListener(
    "click",
    function (event) {

        if (
            pesquisaVaca &&
            !pesquisaVaca.contains(
                event.target
            ) &&
            !resultadosVacas.contains(
                event.target
            )
        ) {

            resultadosVacas.style.display =
                "none";

        }

    }
);

</script>