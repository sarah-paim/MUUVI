<?php
include_once("conexao.php");

$idAnimal = $_GET['id'] ?? null;

$idAnimal = $_GET['id'] ?? null;

if (!$idAnimal || !filter_var($idAnimal, FILTER_VALIDATE_INT)) {
    die("Animal não encontrado.");
}

// BUSCAR INFORMAÇÕES DO ANIMAL

$sqlAnimal = "SELECT * FROM tb_animal WHERE tb_id_animal = ?";

$stmtAnimal = mysqli_prepare($conexao, $sqlAnimal);
mysqli_stmt_bind_param($stmtAnimal, "i", $idAnimal);
mysqli_stmt_execute($stmtAnimal);

$resultadoAnimal = mysqli_stmt_get_result($stmtAnimal);
$animal = mysqli_fetch_assoc($resultadoAnimal);

if (!$animal) {
    die("Animal não encontrado.");
}

// BUSCAR SOMENTE OS REGISTROS DE SAÚDE DESTE ANIMAL

$sqlSaude = "SELECT
                tb_data_ocorrencia_saude,
                tb_tipo_regist_saude,
                tb_tratamento_saude,
                tb_medicamento_saude,
                tb_obs_saude
             FROM tb_saude
             WHERE fk_tb_animal_tb_id_animal = ?
             ORDER BY tb_data_ocorrencia_saude DESC";

$stmtSaude = mysqli_prepare($conexao, $sqlSaude);
mysqli_stmt_bind_param($stmtSaude, "i", $idAnimal);
mysqli_stmt_execute($stmtSaude);

$resultadoSaude = mysqli_stmt_get_result($stmtSaude);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relatórios de Saúde</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="stylerelatoriosaudeind.css?v=<?php echo time(); ?>">
</head>

<body>

    <?php include_once("menu.php"); ?>

<main class="relatorio-conteudo">

    <!-- CABEÇALHO -->

    <section class="relatorio-header">

        <div class="relatorio-titulo">

            <img src="img/saud.png" alt="Ícone Saúde">

            <div>
                <h1>Relatórios de Saúde</h1>
                <p>Confira os registros de saúde do animal</p>
            </div>

        </div>

    </section>


    <!-- IDENTIFICAÇÃO DO ANIMAL -->

    <section class="animal-relatorio">

        <div class="foto-relatorio">

            <?php if (!empty($animal['tb_foto_animal'])): ?>

                <img
                    src="data:image/jpeg;base64,<?= base64_encode($animal['tb_foto_animal']); ?>"
                    alt="Foto do animal">

            <?php else: ?>

                <img src="img/placeholder.png" alt="Foto do animal">

            <?php endif; ?>

        </div>

        <div class="identificacao-relatorio">

            <h2>
                <?= htmlspecialchars($animal['tb_nome_animal']) ?>
            </h2>

            <span>
                <?= htmlspecialchars($animal['tb_brinco_animal']) ?>
            </span>

        </div>

    </section>


    <!-- HISTÓRICO DE SAÚDE -->

    <section class="historico-saude">

        <div class="titulo-historico">

            <span class="icone-saude">♡</span>

            <h2>Histórico de Saúde</h2>

        </div>


        <div class="tabela-container">

            <table class="tabela-saude">

                <thead>

                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Tratamento</th>
                        <th>Medicamento</th>
                        <th>Observações</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($resultadoSaude) > 0): ?>

                        <?php while ($registro = mysqli_fetch_assoc($resultadoSaude)): ?>

                            <tr>

                                <td>
                                    <?= !empty($registro['tb_data_ocorrencia_saude'])
                                        ? date('d/m/Y', strtotime($registro['tb_data_ocorrencia_saude']))
                                        : '—' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['tb_tipo_regist_saude'] ?? '—') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['tb_tratamento_saude'] ?? '—') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['tb_medicamento_saude'] ?? '—') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['tb_obs_saude'] ?? '—') ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="sem-registros">
                                Nenhum registro de saúde encontrado para este animal.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <div class="voltar-relatorio">

        <a href="perfilrebanho.php?id=<?= $animal['tb_id_animal'] ?>">
            ← &nbsp; Voltar para o perfil
        </a>

    </div>

</main>

</body>
</html>