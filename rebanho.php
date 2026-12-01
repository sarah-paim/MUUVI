<?php
include_once("conexao.php");
require_once("funcoes.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'modal.php';
    exit();
}

$animais = listarAnimais();

$total = 0;
$vacas = 0;
$novilhas = 0;
$bezerros = 0;

$lista = [];

while ($a = mysqli_fetch_assoc($animais)) {

    $lista[] = $a;
    $total++;

    if ($a['tb_categoria_animal'] === "Vaca") {
        $vacas++;
    }

    if ($a['tb_categoria_animal'] === "Novilha") {
        $novilhas++;
    }

    if ($a['tb_categoria_animal'] === "Bezerro") {
        $bezerros++;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

    <link rel="stylesheet" href="stylerebanho.css?v=<?php echo time(); ?>">

    <link rel="stylesheet" href="modal.css?v=<?php echo time(); ?>">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <title>Rebanho</title>

</head>

<body>

<?php include_once("menu.php"); ?>

<!-- =====================================================
     CONTEÚDO
====================================================== -->

<main class="conteudo">


    <!-- =====================================================
         CABEÇALHO
    ====================================================== -->

    <section class="cabecalho-rebanho">

        <div>
            <h1>Rebanho</h1>

            <p>
                Gerencie e acompanhe os animais da sua propriedade
            </p>
        </div>


        <div class="cabecalho-acoes">

         <div class="pesquisa-rebanho">

 <input
    type="text"
    placeholder="Buscar animal..."
    class="buscar"
    id="buscarAnimal"
    autocomplete="off"
>

<button
    type="button"
    id="limparBusca"
    class="limpar-busca"
    aria-label="Limpar busca"
    hidden
>
    &times;
</button>

    <div id="resultados-rebanho">

        <?php foreach ($lista as $animal): ?>

            <?php
    $situacao = trim($animal['tb_situacao_animal'] ?? '');

    if ($situacao === '') {
        $situacao = 'Normal';
    }

    $classeSituacao = 'situacao-normal';

    switch ($situacao) {
        case 'Prenha':
            $classeSituacao = 'situacao-prenha';
            break;

        case 'Em lactação':
            $classeSituacao = 'situacao-lactacao';
            break;

        case 'Seca':
            $classeSituacao = 'situacao-seca';
            break;

        case 'Vazia':
            $classeSituacao = 'situacao-vazia';
            break;

        case 'Novilha':
            $classeSituacao = 'situacao-novilha';
            break;
    }
?>

            <div
                class="resultado-rebanho"
                data-id="<?= (int) $animal['tb_id_animal'] ?>"
                data-pesquisa="<?= htmlspecialchars(
                    strtolower(
                        ($animal['tb_brinco_animal'] ?? '') . ' ' .
                        ($animal['tb_nome_animal'] ?? '')
                    ),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >
                <?= htmlspecialchars(
                    (!empty($animal['tb_brinco_animal'])
                        ? $animal['tb_brinco_animal'] . ' - '
                        : '') .
                    ($animal['tb_nome_animal'] ?? ''),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>

        <?php endforeach; ?>

    </div>

</div>

            <button
                type="button"
                class="btn-verde"
                id="abrirModal"
            >
                Cadastrar animal
            </button>

        </div>

    </section>


    <!-- =====================================================
         ABAS
    ====================================================== -->

    <div class="abas">

        <span class="ativa">
            Todos
        </span>

        <span>
            Vacas
        </span>

        <span>
            Novilhas
        </span>

        <span>
            Bezerros
        </span>

    </div>


    <!-- =====================================================
         CARDS DE RESUMO
    ====================================================== -->

    <section class="cards-resumo">


        <!-- TOTAL DE ANIMAIS -->

        <div class="card-resumo">

          <div class="icone-card">

    <img src="img/rebanho.png" alt="Rebanho">

</div>

            <div>
                <p>Total de animais</p>
                <h2><?= $total ?></h2>
            </div>

        </div>


        <!-- VACAS -->

        <div class="card-resumo">

          <div class="icone-card">

    <img src="img/vaca.png" alt="Vacas">

</div>

            <div>
                <p>Vacas</p>
                <h2><?= $vacas ?></h2>
            </div>

        </div>


        <!-- NOVILHAS -->

        <div class="card-resumo">

          <div class="icone-card">

    <img src="img/novilha.png" alt="Vacas">

</div>

            <div>
                <p>Novilhas</p>
                <h2><?= $novilhas ?></h2>
            </div>

        </div>


        <!-- BEZERROS -->

        <div class="card-resumo">

     <div class="icone-card">

    <img src="img/bezerro.png" alt="Vacas">

</div>

            <div>
                <p>Bezerros</p>
                <h2><?= $bezerros ?></h2>
            </div>

        </div>

    </section>


    <!-- =====================================================
         FILTROS
    ====================================================== -->

   <section class="filtros">

    <select id="filtroCategoria">
        <option value="">Todas as categorias</option>
        <option value="Vaca">Vaca</option>
        <option value="Novilha">Novilha</option>
        <option value="Bezerro">Bezerro</option>
    </select>

    <select id="filtroSituacao">
        <option value="">Todas as situações</option>
        <option value="Em lactação">Em lactação</option>
        <option value="Novilha">Novilha</option>
        <option value="Prenha">Prenha</option>
        <option value="Vazia">Vazia</option>
        <option value="Seca">Seca</option>
    </select>

</section>


    <!-- =====================================================
         TABELA DE ANIMAIS
    ====================================================== -->

    <section class="tabela">

        <table>

            <thead>

                <tr>
                    <th>Animal</th>
                    <th>Categoria</th>
                    <th>Raça</th>
                    <th>Peso</th>
                    <th>Situação</th>
                    <th>Ações</th>
                </tr>

            </thead>



<tbody>

    <?php foreach ($lista as $animal): ?>

        <?php
            $situacao = trim($animal['tb_situacao_animal'] ?? '');

            if ($situacao === '') {
                $situacao = 'Normal';
            }

            $classeSituacao = 'situacao-normal';

            switch ($situacao) {
                case 'Prenha':
                    $classeSituacao = 'situacao-prenha';
                    break;

                case 'Em lactação':
                    $classeSituacao = 'situacao-lactacao';
                    break;

                case 'Seca':
                    $classeSituacao = 'situacao-seca';
                    break;

                case 'Vazia':
                    $classeSituacao = 'situacao-vazia';
                    break;

                case 'Novilha':
                    $classeSituacao = 'situacao-novilha';
                    break;
            }
        ?>

        <tr
            IdAnimal="<?= (int) $animal['tb_id_animal'] ?>"
            CategoriaAnimal="<?= htmlspecialchars($animal['tb_categoria_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            SituacaoAnimal="<?= htmlspecialchars($animal['tb_situacao_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

            <!-- ANIMAL -->

            <td>
                <a
                    href="perfilrebanho.php?id=<?= (int) $animal['tb_id_animal'] ?>"
                    class="link-animal"
                >

                    <div class="animal">

                        <div class="foto-animal">

                            <?php if (!empty($animal['tb_foto_animal'])): ?>

                                <img
                                    src="data:image/jpeg;base64,<?= base64_encode($animal['tb_foto_animal']) ?>"
                                    class="foto-animal-tabela"
                                    alt="Foto de <?= htmlspecialchars($animal['tb_nome_animal'] ?? 'animal') ?>"
                                >

                            <?php else: ?>

                                <div class="foto-animal-sem-foto">
                                    <i class=""></i>
                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="dados-animal">

                            <strong>
                                <?= htmlspecialchars($animal['tb_nome_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </strong>

                            <small>
                                <?= htmlspecialchars($animal['tb_brinco_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </small>

                        </div>

                    </div>

                </a>
            </td>


            <!-- CATEGORIA -->

            <td>
                <div class="informacao-tabela">

                    <span class="ponto-categoria"></span>

                    <span>
                        <?= htmlspecialchars($animal['tb_categoria_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </div>
            </td>


            <!-- RAÇA -->

            <td>
                <?= htmlspecialchars($animal['tb_raca_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>


            <!-- PESO -->

            <td>
                <?= htmlspecialchars($animal['tb_peso_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?> kg
            </td>


            <!-- SITUAÇÃO -->

            <td>
                <div class="informacao-tabela">

                    <span class="ponto-situacao <?= $classeSituacao ?>"></span>

                    <span>
                        <?= htmlspecialchars($situacao, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </div>
            </td>


            <!-- AÇÕES -->

            <td>

                <div class="acoes-animal">

                    <!-- EDITAR -->

                    <button
                        type="button"
                        class="acao btnEditar"

                        data-id="<?= (int) $animal['tb_id_animal'] ?>"

                        data-nome="<?= htmlspecialchars($animal['tb_nome_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-brinco="<?= htmlspecialchars($animal['tb_brinco_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-categoria="<?= htmlspecialchars($animal['tb_categoria_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-raca="<?= htmlspecialchars($animal['tb_raca_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-nascimento="<?= htmlspecialchars($animal['tb_data_nasc'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-inseminacao="<?= htmlspecialchars($animal['tb_data_insem_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-peso="<?= htmlspecialchars($animal['tb_peso_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-situacao="<?= htmlspecialchars($animal['tb_situacao_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"

                        data-obs="<?= htmlspecialchars($animal['tb_obs_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                        <i class="fa-solid fa-pen"></i>
                        <span>Editar</span>

                    </button>


                    <!-- EXCLUIR -->

                    <form
                        action="deletar.php"
                        method="POST"
                        class="form-excluir-animal"
                        onsubmit="return confirm('Tem certeza que deseja excluir este animal?');"
                    >

                        <input
                            type="hidden"
                            name="id_animal"
                            value="<?= (int) $animal['tb_id_animal'] ?>"
                        >

                        <button
                            type="submit"
                            class="acao btnExcluir"
                        >

                            <i class="fa-solid fa-trash"></i>
                            <span>Excluir</span>

                        </button>

                    </form>

                </div>

            </td>

        </tr>

    <?php endforeach; ?>

</tbody>

        </table>

        <!-- paginação -->
        <div class="paginacao-rebanho">
            <button type="button" id="paginaAnterior" disabled>
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <span id="infoPagina">Página 1</span>

            <button type="button" id="paginaProxima" disabled>
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

    </section>

</main>


<!-- =====================================================
     MODAL CADASTRAR / EDITAR
====================================================== -->

<?php include 'modal.php'; ?>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script src="./javaS.js?v=<?php echo time(); ?>"></script>
<script src="./paginacao.js?v=<?php echo time(); ?>"></script>

</body>
</html>