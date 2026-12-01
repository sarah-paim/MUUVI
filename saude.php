<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $animal = $_POST['animal'];
    $tipo_registro = $_POST['tipo_registro'];
    $data_registro = $_POST['data_ocorrencia'];
    $gravidade = !empty($_POST['gravidade']) ? $_POST['gravidade'] : NULL;
    $tratamento = !empty($_POST['tratamento']) ? $_POST['tratamento'] : NULL;
    $quarto_afetado = !empty($_POST['quarto_afetado']) ? $_POST['quarto_afetado'] : NULL;
    $alteracao_leite = !empty($_POST['alteracao_leite']) ? $_POST['alteracao_leite'] : NULL;
    $membro_afetado = !empty($_POST['membro_afetado']) ? $_POST['membro_afetado'] : NULL;
    $problema_casco = !empty($_POST['problema_casco']) ? $_POST['problema_casco'] : NULL;
    $dificuldade_andar = !empty($_POST['dificuldade_andar']) ? $_POST['dificuldade_andar'] : NULL;
    $local_ferimento = !empty($_POST['local_ferimento']) ? $_POST['local_ferimento'] : NULL;
    $data_inicio = !empty($_POST['data_inicio']) ? $_POST['data_inicio'] : NULL;
    $data_fim = !empty($_POST['data_fim']) ? $_POST['data_fim'] : NULL;
    $medicamento = !empty($_POST['medicamento']) ? $_POST['medicamento'] : NULL;
    $descricao = !empty($_POST['descricao']) ? $_POST['descricao'] : NULL;
    $proxima_data = !empty($_POST['data_proxima']) ? $_POST['data_proxima'] : NULL;


$sinais = NULL;

if ($tipo_registro == "Mastite") {

    $sinais = !empty($_POST['sinais_mastite'])
        ? $_POST['sinais_mastite']
        : NULL;

} elseif ($tipo_registro == "Tristeza bovina") {

    $sinais = !empty($_POST['sinais_tristeza'])
        ? $_POST['sinais_tristeza']
        : NULL;
}

  $sql = "INSERT INTO tb_saude
(
    tb_tipo_regist_saude,
    tb_gravidade_saude,
    tb_tratamento_saude,
    tb_medicamento_saude,
    tb_data_ocorrencia_saude,
    tb_quarto_afetado_saude,
    tb_alteracao_leite_saude,
    tb_sinais_saude,
    tb_membro_afetado_saude,
    tb_problema_casco_saude,
    tb_dificuldade_andar_saude,
    tb_local_ferimento_saude,
    tb_data_inicio_saude,
    tb_data_proxima_saude,
    tb_data_fim_saude,
    tb_obs_saude,
    fk_tb_animal_tb_id_animal
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

  $stmt->bind_param(
    "ssssssssssssssssi",
    $tipo_registro,
    $gravidade,
    $tratamento,
    $medicamento,
    $data_registro,
    $quarto_afetado,
    $alteracao_leite,
    $sinais,
    $membro_afetado,
    $problema_casco,
    $dificuldade_andar,
    $local_ferimento,
    $data_inicio,
    $proxima_data,
    $data_fim,
    $descricao,
    $animal
);

    if ($stmt->execute()) {

    echo "<script>
            alert('Registro de saúde cadastrado com sucesso!');
            window.location.href='saude.php';
          </script>";
    exit;

} else {

    echo "<script>
            alert('Erro ao salvar o registro.');
          </script>";
}

    $stmt->close();
}


$sql_animais = "SELECT tb_id_animal, tb_nome_animal, tb_brinco_animal
                FROM tb_animal
                ORDER BY tb_brinco_animal";

$resultado = $conexao->query($sql_animais);

?>

<html>

    <head>
        <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    </head>
    <body>
         <?php include_once("menu.php"); ?>

   <section class="saude">

    <div class="saude-header">
        <img src="img/saud.png" width="50" alt="Ícone Saúde">
        <h2>Registrar Saúde</h2>
    </div>

    <div class="saude-header2">
        <h2> Registre uma ocorrência de saúde do seu rebanho </h2>
    </div>

<form class="form-saude" method="POST">

    <!-- INFORMAÇÕES DO ANIMAL -->
    <div class="form-titulo">
        <img src="img/rebanho.png" width="35" alt="Ícone Rebanho">
        <h3>Informações do animal</h3>
    </div>

    <div class="form-linha">

        <div class="campo">
            <label for="animal">
                Animal <span>*</span>
            </label>

    <input
    type="text"
    id="pesquisa-animal"
    placeholder="Pesquise pelo nome ou brinco..."
    autocomplete="off">

<input
    type="hidden"
    id="animal"
    name="animal"
    required>

<div id="resultados-animais">

    <?php while ($animal = $resultado->fetch_assoc()) { ?>

        <div
            class="resultado-animal"
            data-id="<?php echo $animal['tb_id_animal']; ?>"
            data-pesquisa="<?php echo strtolower($animal['tb_brinco_animal'] . ' ' . $animal['tb_nome_animal']); ?>">

            <?php echo $animal['tb_brinco_animal'] . " - " . $animal['tb_nome_animal']; ?>

        </div>

    <?php } ?>

</div>
        </div>

        <div class="campo">
            <label for="data_ocorrencia">
                Data da ocorrência <span>*</span>
            </label>

            <input
                type="date"
                id="data_ocorrencia"
                name="data_ocorrencia"
                required>
        </div>

    </div>

    <!-- TIPO DE REGISTRO -->
    <div class="campo">

        <label for="tipo_registro">
            Tipo de registro <span>*</span>
        </label>

        <select
            id="tipo_registro"
            name="tipo_registro"
            onchange="mostrarCampos()"
            required>

            <option value="">
                Selecione o tipo de registro
            </option>

            <option value="Mastite">
                Mastite
            </option>

            <option value="Saúde do casco">
                Saúde do casco
            </option>

            <option value="Tristeza bovina">
                Tristeza bovina
            </option>

            <option value="Ferimento/lesão">
                Ferimento/lesão
            </option>

            <option value="Outro" selected>
                Outro
            </option>

        </select>

    </div>


    <!-- ========================================= -->
    <!-- CAMPOS DA MASTITE -->
    <!-- ========================================= -->

    <div id="campos-mastite" class="campos-tipo">

        <div class="form-titulo">
            <h3>Informações da mastite</h3>
        </div>

        <div class="form-linha">

            <div class="campo">
                <label for="quarto_afetado">
                    Quarto do úbere afetado
                </label>

                <select id="quarto_afetado" name="quarto_afetado">

                    <option value="">
                        Selecione
                    </option>

                    <option value="Anterior direito">
                        Anterior direito
                    </option>

                    <option value="Anterior esquerdo">
                        Anterior esquerdo
                    </option>

                    <option value="Posterior direito">
                        Posterior direito
                    </option>

                    <option value="Posterior esquerdo">
                        Posterior esquerdo
                    </option>

                    <option value="Mais de um quarto">
                        Mais de um quarto
                    </option>

                </select>
            </div>


            <div class="campo">
                <label for="alteracao_leite">
                    Alteração no leite
                </label>

                <select id="alteracao_leite" name="alteracao_leite">

                    <option value="">
                        Selecione
                    </option>

                    <option value="Não">
                        Não
                    </option>

                    <option value="Sim">
                        Sim
                    </option>

                </select>
            </div>

        </div>


        <div class="campo">

            <label for="sinais_mastite">
                Sinais observados
            </label>

            <textarea
                id="sinais_mastite"
                name="sinais_mastite"
                maxlength="500"
                placeholder="Descreva os sinais observados..."></textarea>

        </div>

    </div>


    <!-- ========================================= -->
    <!-- CAMPOS DO CASCO -->
    <!-- ========================================= -->

    <div id="campos-casco" class="campos-tipo">

        <div class="form-titulo">
            <h3>Informações do casco</h3>
        </div>

        <div class="form-linha">

            <div class="campo">

                <label for="membro_afetado">
                    Membro afetado
                </label>

                <select
                    id="membro_afetado"
                    name="membro_afetado">

                    <option value="">
                        Selecione
                    </option>

                    <option value="Anterior direito">
                        Anterior direito
                    </option>

                    <option value="Anterior esquerdo">
                        Anterior esquerdo
                    </option>

                    <option value="Posterior direito">
                        Posterior direito
                    </option>

                    <option value="Posterior esquerdo">
                        Posterior esquerdo
                    </option>

                </select>

            </div>


            <div class="campo">

                <label for="problema_casco">
                    Problema identificado
                </label>

                <select
                    id="problema_casco"
                    name="problema_casco">

                    <option value="">
                        Selecione
                    </option>

                    <option value="Ferida">
                        Ferida
                    </option>

                    <option value="Inflamação">
                        Inflamação
                    </option>

                    <option value="Infecção">
                        Infecção
                    </option>

                    <option value="Problema de locomoção">
                        Problema de locomoção
                    </option>

                    <option value="Outro">
                        Outro
                    </option>

                </select>

            </div>

        </div>


        <div class="campo">

            <label for="dificuldade_andar">
                Dificuldade para andar
            </label>

            <select
                id="dificuldade_andar"
                name="dificuldade_andar">

                <option value="">
                    Selecione
                </option>

                <option value="Não">
                    Não
                </option>

                <option value="Leve">
                    Leve
                </option>

                <option value="Moderada">
                    Moderada
                </option>

                <option value="Grave">
                    Grave
                </option>

            </select>

        </div>

    </div>


    <!-- ========================================= -->
    <!-- CAMPOS DA TRISTEZA BOVINA -->
    <!-- ========================================= -->

    <div id="campos-tristeza" class="campos-tipo">

        <div class="form-titulo">
            <h3>Informações da tristeza bovina</h3>
        </div>

        <div class="campo">

            <label for="sinais_tristeza">
                Sinais observados
            </label>

            <textarea
                id="sinais_tristeza"
                name="sinais_tristeza"
                maxlength="500"
                placeholder="Descreva os sinais observados..."></textarea>

        </div>

    </div>


    <!-- ========================================= -->
    <!-- FERIMENTO -->
    <!-- ========================================= -->

    <div id="campos-ferimento" class="campos-tipo">

        <div class="form-titulo">
            <h3>Informações do ferimento</h3>
        </div>

        <div class="campo">

            <label for="local_ferimento">
                Local do ferimento
            </label>

            <input
                type="text"
                id="local_ferimento"
                name="local_ferimento"
                placeholder="Informe o local do ferimento">

        </div>

    </div>


    <!-- ========================================= -->
    <!-- CAMPOS COMUNS -->
    <!-- ========================================= -->

    <div id="campos-comuns">

        <div class="form-titulo">
            <h3>Tratamento e acompanhamento</h3>
        </div>


        <div class="form-linha">

            <div class="campo">

                <label for="gravidade">
                    Gravidade
                </label>

                <select id="gravidade" name="gravidade">

                    <option value="">
                        Selecione
                    </option>

                    <option value="Leve">
                        Leve
                    </option>

                    <option value="Moderada">
                        Moderada
                    </option>

                    <option value="Grave">
                        Grave
                    </option>

                </select>

            </div>


            <div class="campo">

                <label for="medicamento">
                    Medicamento
                </label>

                <input
                    type="text"
                    id="medicamento"
                    name="medicamento"
                    placeholder="Digite o nome do medicamento">

            </div>

        </div>


        <div class="campo">

            <label for="tratamento">
                Tratamento realizado
            </label>

            <textarea
                id="tratamento"
                name="tratamento"
                maxlength="500"
                placeholder="Descreva o tratamento realizado..."></textarea>

        </div>


        <div class="form-linha">

            <div class="campo">

                <label for="data_inicio">
                    Data de início do tratamento
                </label>

                <input
                    type="date"
                    id="data_inicio"
                    name="data_inicio">

            </div>


            <div class="campo">

                <label for="data_proxima">
                    Próxima aplicação
                </label>

                <input
                    type="date"
                    id="data_proxima"
                    name="data_proxima">

            </div>

        </div>


        <div class="campo">

            <label for="data_fim">
                Data prevista para término
            </label>

            <input
                type="date"
                id="data_fim"
                name="data_fim">

        </div>


        <div class="campo">

            <label for="descricao">
                Observações
            </label>

            <textarea
                id="descricao"
                name="descricao"
                maxlength="500"
                placeholder="Adicione outras informações importantes..."></textarea>

        </div>

    </div>


    <!-- BOTÕES -->

    <div class="form-botoes">

        <button
            type="button"
            class="btn-cancelar">

            ✕ &nbsp; Cancelar

        </button>


        <button
            type="submit"
            class="btn-registrar">

            ✓ &nbsp; Registrar saúde

        </button>

    </div>

</form>
<br><br><br>

</section>

<script>

const pesquisaAnimal = document.getElementById("pesquisa-animal");
const resultadosAnimais = document.getElementById("resultados-animais");
const animalSelecionado = document.getElementById("animal");

const animais = document.querySelectorAll(".resultado-animal");


pesquisaAnimal.addEventListener("input", function() {

    const pesquisa = this.value.toLowerCase().trim();

    resultadosAnimais.style.display = "block";

    animais.forEach(function(animal) {

        const texto = animal.getAttribute("data-pesquisa");

        if (texto.includes(pesquisa)) {
            animal.style.display = "block";
        } else {
            animal.style.display = "none";
        }

    });

});


animais.forEach(function(animal) {

    animal.addEventListener("click", function() {

        const id = this.getAttribute("data-id");
        const nome = this.textContent.trim();

        animalSelecionado.value = id;

        pesquisaAnimal.value = nome;

        resultadosAnimais.style.display = "none";

    });

});


pesquisaAnimal.addEventListener("focus", function() {

    resultadosAnimais.style.display = "block";

});

function mostrarCampos() {

    const tipo = document.getElementById("tipo_registro").value;

    document.querySelectorAll(".campos-tipo").forEach(function(campo) {
        campo.style.display = "none";
    });


    if (tipo === "Mastite") {
        document.getElementById("campos-mastite").style.display = "block";
    }

    else if (tipo === "Saúde do casco") {
        document.getElementById("campos-casco").style.display = "block";
    }

    else if (tipo === "Tristeza bovina") {
        document.getElementById("campos-tristeza").style.display = "block";
    }

    else if (tipo === "Ferimento/lesão") {
        document.getElementById("campos-ferimento").style.display = "block";
    }
}


/* =========================================
   SELECTS PERSONALIZADOS - SAÚDE
========================================= */

document.querySelectorAll(".form-saude .campo select").forEach(function(select) {

    if (select.dataset.personalizado === "sim") return;

    select.dataset.personalizado = "sim";

    const container = document.createElement("div");
    container.className = "select-saude-personalizado";

    select.parentNode.insertBefore(container, select);

    select.classList.add("select-saude-original");
    container.appendChild(select);

    const botao = document.createElement("button");
    botao.type = "button";
    botao.className = "botao-select-saude";

    const texto = document.createElement("span");
    const seta = document.createElement("span");
    seta.className = "seta-select-saude";

    botao.appendChild(texto);
    botao.appendChild(seta);

    const opcoes = document.createElement("div");
    opcoes.className = "opcoes-select-saude";

    container.appendChild(botao);
    container.appendChild(opcoes);

    function atualizarSelect() {

        const selecionada = select.options[select.selectedIndex];

        texto.textContent = selecionada
            ? selecionada.textContent.trim()
            : "Selecione";

        opcoes.innerHTML = "";

        Array.from(select.options).forEach(function(option) {

            const item = document.createElement("button");

            item.type = "button";
            item.className = "opcao-select-saude";
            item.textContent = option.textContent.trim();

            if (option.selected) {
                item.classList.add("selecionada");
            }

            item.addEventListener("click", function() {

                select.value = option.value;

                select.dispatchEvent(
                    new Event("change", { bubbles: true })
                );

                container.classList.remove("aberto");

                atualizarSelect();

            });

            opcoes.appendChild(item);

        });
    }

    botao.addEventListener("click", function() {

        document.querySelectorAll(".select-saude-personalizado.aberto")
            .forEach(function(aberto) {
                if (aberto !== container) {
                    aberto.classList.remove("aberto");
                }
            });

        container.classList.toggle("aberto");

    });

    select.addEventListener("change", atualizarSelect);

    document.addEventListener("click", function(e) {

        if (!container.contains(e.target)) {
            container.classList.remove("aberto");
        }

    });

    atualizarSelect();

});

</script>

    </body>
</html>