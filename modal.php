<?php

include_once('conexao.php');
require_once "funcoes.php";
include 'data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fotoAnimal = null;

    if (
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] === UPLOAD_ERR_OK &&
        !empty($_FILES['foto']['tmp_name'])
    ) {
        $tiposPermitidos = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $tipoArquivo = mime_content_type($_FILES['foto']['tmp_name']);

        if (in_array($tipoArquivo, $tiposPermitidos)) {

            // Limite de 5 MB
            if ($_FILES['foto']['size'] <= 5 * 1024 * 1024) {

                // Lê a imagem para salvar no MEDIUMBLOB
                $fotoAnimal = file_get_contents(
                    $_FILES['foto']['tmp_name']
                );
            }
        }
    }

    if (!empty($_POST['id_animal'])) {

        alterarAnimal(
            (int) $_POST['id_animal'],
            $_POST['nome'] ?? '',
            $_POST['brinco'] ?? '',
            $_POST['categoria'] ?? '',
            $_POST['raca'] ?? '',
            !empty($_POST['dataNasci'])
            ? $_POST['dataNasci']
            : null,

            !empty($_POST['dataInseminacao'])
            ? $_POST['dataInseminacao']
            : null,
            (float) ($_POST['peso'] ?? 0),
            $_POST['situacao'] ?? '',
            $_POST['obs'] ?? '',
            $fotoAnimal
        );

    } else {

        $resultado = cadastrarAnimal(
            $_POST['nome'] ?? '',
            $_POST['brinco'] ?? '',
            $_POST['categoria'] ?? '',
            $_POST['raca'] ?? '',
            !empty($_POST['dataNasci'])
                ? $_POST['dataNasci']
                : null,
            !empty($_POST['dataInseminacao'])
                ? $_POST['dataInseminacao']
                : null,
            (float) ($_POST['peso'] ?? 0),
            $_POST['situacao'] ?? '',
            $_POST['obs'] ?? '',
            $fotoAnimal
        );

        if ($resultado === "brinco_duplicado") {
            echo "<script>
                alert('Este número de brinco já está cadastrado. Informe outro número.');
                window.location.href = 'rebanho.php';
            </script>";
            exit();
        }
    }



    // Volta para a página do rebanho
    header("Location: rebanho.php");
    exit();
}

?>


<!-- =====================================================
     MODAL CADASTRAR / EDITAR ANIMAL
====================================================== -->

<div id="modalAnimal" class="modal">

    <div class="modal-conteudo">


        <!-- =================================================
             CABEÇALHO
        ================================================== -->

        <div class="modal-header">

            <div>

                <h2 id="modalTitulo">
                    Cadastrar Animal
                </h2>

                <p id="modalSubtitulo">
                    Cadastre um novo animal da propriedade.
                </p>

            </div>

            <span id="fecharModal" class="fechar">
                &times;
            </span>

        </div>


        <!-- =================================================
             FORMULÁRIO
        ================================================== -->

        <form
            method="POST"
            class="form-grid"
            enctype="multipart/form-data"
        >


            <!-- ID DO ANIMAL -->
            <!-- Fica vazio no cadastro -->
            <!-- Recebe o ID quando estiver editando -->

            <input
                type="hidden"
                name="id_animal"
                id="modal_id"
                value=""
            >


            <!-- =================================================
                 BRINCO
            ================================================== -->

            <div class="campo full">

                <label class="required">
                    Brinco
                </label>

                <input
                    type="text"
                    name="brinco"
                    id="modal_brinco"
                    required
                >

            </div>


            <!-- =================================================
                 NOME
            ================================================== -->

            <div class="campo full">

                <label>
                    Nome
                </label>

                <input
                    type="text"
                    name="nome"
                    id="modal_nome"
                >

            </div>


            <!-- =================================================
                 FOTO
            ================================================== -->

            <div class="campo full campo-foto">

                <label>
                    Foto do animal
                </label>

                <input
                    type="file"
                    name="foto"
                    id="modal_foto"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small class="foto-ajuda">
                    Formatos permitidos: JPG, PNG ou WEBP.
                    Tamanho máximo: 5 MB.
                </small>

            </div>


            <!-- =================================================
                 CATEGORIA
            ================================================== -->

            <div class="campo">

                <label class="required">
                    Categoria
                </label>

                <select
                    name="categoria"
                    id="modal_categoria"
                    required
                >

                    <option value="">
                        Selecione
                    </option>

                    <option value="Vaca">
                        Vaca
                    </option>

                    <option value="Novilha">
                        Novilha
                    </option>

                    <option value="Bezerro">
                        Bezerro
                    </option>

                </select>

            </div>


            <!-- =================================================
                 RAÇA
            ================================================== -->

            <div class="campo">

                <label>
                    Raça
                </label>

                <input
                    type="text"
                    name="raca"
                    id="modal_raca"
                >

            </div>


            <!-- =================================================
                 DATA DE NASCIMENTO
            ================================================== -->

            <div class="campo">

                <label>
                    Data de nascimento
                </label>

                <input
                    type="date"
                    name="dataNasci"
                    id="modal_dataNasci"
                >

            </div>


            <!-- =================================================
                 DATA DE INSEMINAÇÃO
            ================================================== -->

            <div class="campo">

                <label>
                    Data de inseminação
                </label>

                <input
                    type="date"
                    name="dataInseminacao"
                    id="modal_dataInseminacao"
                >

            </div>


            <!-- =================================================
                 PESO
            ================================================== -->

            <div class="campo">

                <label class="required">
                    Peso (kg)
                </label>

                <input
                    type="number"
                    name="peso"
                    id="modal_peso"
                    step="0.01"
                    min="0"
                    required
                >

            </div>


            <!-- =================================================
                 SITUAÇÃO
            ================================================== -->

            <div class="campo">

                <label>
                    Situação
                </label>

                <select
                    name="situacao"
                    id="modal_situacao"
                >

                    <option value="">
                        Selecione
                    </option>

                    <option value="Em lactação">
                        Em lactação
                    </option>

                    <option value="Novilha">
                        Novilha
                    </option>

                    <option value="Prenha">
                        Prenha
                    </option>

                    <option value="Vazia">
                        Vazia
                    </option>

                    <option value="Seca">
                        Seca
                    </option>

                </select>

            </div>


            <!-- =================================================
                 OBSERVAÇÃO
            ================================================== -->

            <div class="campo full">

                <label>
                    Observação
                </label>

                <input
                    type="text"
                    name="obs"
                    id="modal_obs"
                >

            </div>


            <!-- =================================================
                 BOTÕES
            ================================================== -->

            <div class="acoes full">

                <button
                    type="button"
                    id="cancelarModal"
                    class="btn-cancelar"
                >
                    Cancelar
                </button>


                <button
                    type="submit"
                    id="btnSalvarModal"
                    class="btn-salvar"
                >
                    Salvar animal
                </button>

            </div>

        </form>

    </div>

</div>