
<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once('conexao.php');
require_once "funcoes.php";

// confirma alerta de saúde

if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["confirmar_alerta"])
) {
    $idSaude = (int) $_POST["id_saude"];
    $tipoAlerta = $_POST["tipo_alerta"] ?? "";

    if ($tipoAlerta == "aplicacao") {
        $sql = "UPDATE tb_saude
                SET tb_aplicacao_concluida = 1
                WHERE tb_id_saude = ?";
    } elseif ($tipoAlerta == "tratamento") {
        $sql = "UPDATE tb_saude
                SET tb_tratamento_concluido = 1
                WHERE tb_id_saude = ?";
    } else {
        exit("Tipo de alerta inválido.");
    }

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $idSaude);
    $stmt->execute();
    $stmt->close();

    header("Location: home.php");
    exit();
}

// dados da página

include 'data.php';

// identifica o produtor

$id_produtor = null;

if (isset($_SESSION['usuario'])) {

    $email = $_SESSION['usuario'];

    $stmt = $conexao->prepare("
        SELECT tb_id_produtor_rural
        FROM tb_produtor_rural
        WHERE tb_email_produtor_rural = ?
    ");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($produtor = $resultado->fetch_assoc()) {
        $id_produtor = $produtor['tb_id_produtor_rural'];
    }

    $stmt->close();
}

// lista os anim

$animais = listarAnimais();

$total = 0;
$vacas = 0;
$novilhas = 0;
$bezerros = 0;
$lista = [];

while ($a = mysqli_fetch_assoc($animais)) {

    $lista[] = $a;
    $total++;

    if ($a['tb_categoria_animal'] == "Vaca") {
        $vacas++;
    }

    if ($a['tb_categoria_animal'] == "Novilha") {
        $novilhas++;
    }

    if ($a['tb_categoria_animal'] == "Bezerro") {
        $bezerros++;
    }
}

// busca alertas de saúde

$sqlAlertas = "
    SELECT
        s.tb_id_saude,
        s.tb_tipo_regist_saude,
        s.tb_data_inicio_saude,
        s.tb_data_proxima_saude,
        s.tb_data_fim_saude,
        s.tb_aplicacao_concluida,
        s.tb_tratamento_concluido,
        a.tb_nome_animal,
        a.tb_brinco_animal
    FROM tb_saude s
    INNER JOIN tb_animal a
        ON a.tb_id_animal = s.fk_tb_animal_tb_id_animal
    WHERE
        (
            s.tb_data_proxima_saude IS NOT NULL
            AND COALESCE(s.tb_aplicacao_concluida, 0) = 0
        )
        OR
        (
            s.tb_data_inicio_saude IS NOT NULL
            AND s.tb_data_fim_saude IS NOT NULL
            AND COALESCE(s.tb_tratamento_concluido, 0) = 0
        )
";

$resultadoAlertas = $conexao->query($sqlAlertas);

$alertas = [];
$hoje = new DateTimeImmutable('today');

while ($a = $resultadoAlertas->fetch_assoc()) {

    $aplicacaoExibida = false;

    $tratamentoAtivo = (
        !empty($a['tb_data_inicio_saude']) &&
        !empty($a['tb_data_fim_saude']) &&
        (int)$a['tb_tratamento_concluido'] === 0 &&
        $hoje >= new DateTimeImmutable($a['tb_data_inicio_saude']) &&
        $hoje <= new DateTimeImmutable($a['tb_data_fim_saude'])
    );

    if (
        !empty($a['tb_data_proxima_saude']) &&
        (int)$a['tb_aplicacao_concluida'] === 0
    ) {

        $data = new DateTimeImmutable($a['tb_data_proxima_saude']);
        $dias = (int)$hoje->diff($data)->format('%r%a');

        if ($dias <= 7) {

            $alertas[] = [
                'id' => $a['tb_id_saude'],
                'tipo' => 'aplicacao',
                'titulo' => 'Próxima aplicação',
                'animal' => $a['tb_nome_animal'],
                'brinco' => $a['tb_brinco_animal'],
                'data' => $data,
                'dias' => $dias,
                'registro' => $a['tb_tipo_regist_saude'],
                'em_tratamento' => $tratamentoAtivo,
                'fim_tratamento' => $tratamentoAtivo
                    ? new DateTimeImmutable($a['tb_data_fim_saude'])
                    : null,
                'texto_botao' => 'Marcar como feito'
            ];

            $aplicacaoExibida = true;
        }
    }

    if ($tratamentoAtivo && !$aplicacaoExibida) {

        $dataFim = new DateTimeImmutable($a['tb_data_fim_saude']);
        $dias = (int)$hoje->diff($dataFim)->format('%r%a');

        $alertas[] = [
            'id' => $a['tb_id_saude'],
            'tipo' => 'tratamento',
            'titulo' => 'Em tratamento',
            'animal' => $a['tb_nome_animal'],
            'brinco' => $a['tb_brinco_animal'],
            'data' => $dataFim,
            'dias' => $dias,
            'registro' => $a['tb_tipo_regist_saude'],
            'em_tratamento' => true,
            'fim_tratamento' => $dataFim,
            'texto_botao' => 'Concluir tratamento'
        ];
    }
}

// define a prioridade dos alertas

$prioritarios = array_filter($alertas, function ($alerta) {
    return $alerta['dias'] <= 1;
});

if (!empty($prioritarios)) {
    $alertas = array_values($prioritarios);
}

usort($alertas, function ($a, $b) {
    return $a['dias'] <=> $b['dias'];
});

$totalAlertasSaude = count($alertas);

// busca alertas de atividades

$alertasAtividades = [];
$totalAlertasAtividades = 0;

if ($id_produtor !== null) {

    // Buscar atividades pendentes para exibição

    $stmt = $conexao->prepare("
        SELECT
            a.tb_id_atividade,
            a.tb_titulo_atividade,
            a.tb_categoria_atividade,
            a.tb_data_atividade,
            a.tb_hora_atividade,
            a.tb_status_atividade,
            an.tb_nome_animal,
            an.tb_brinco_animal
        FROM tb_atividade a
        LEFT JOIN tb_animal an
            ON a.fk_tb_animal_tb_id_animal = an.tb_id_animal
        WHERE a.fk_tb_produtor_rural_tb_id_produtor_rural = ?
          AND a.tb_status_atividade = 'Pendente'
          AND a.tb_data_atividade <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY
            a.tb_data_atividade ASC,
            CASE WHEN a.tb_hora_atividade IS NULL THEN 1 ELSE 0 END,
            a.tb_hora_atividade ASC
        LIMIT 5
    ");

    $stmt->bind_param("i", $id_produtor);
    $stmt->execute();

    $alertasAtividades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    // Contar todas as atividades pendentes do período

    $stmt = $conexao->prepare("
        SELECT COUNT(*) AS total
        FROM tb_atividade
        WHERE fk_tb_produtor_rural_tb_id_produtor_rural = ?
          AND tb_status_atividade = 'Pendente'
          AND tb_data_atividade <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ");

    $stmt->bind_param("i", $id_produtor);
    $stmt->execute();

    $resultadoContagem = $stmt->get_result();
    $contagem = $resultadoContagem->fetch_assoc();

    $totalAlertasAtividades = (int)$contagem['total'];

    $stmt->close();
}

// total de alertas

$totalAlertas = $totalAlertasSaude + $totalAlertasAtividades;

// produção de leite hoje

$sqlLeiteHoje = "
    SELECT COALESCE(SUM(tb_qnt_leite), 0) AS total_leite
    FROM tb_leite
    WHERE tb_data_coleta_leite = CURDATE()
";

$resultadoLeiteHoje = $conexao->query($sqlLeiteHoje);
$leiteHoje = $resultadoLeiteHoje->fetch_assoc();
$totalLeiteHoje = $leiteHoje['total_leite'];

// vacas em lactação

$sqlLactacao = "
    SELECT COUNT(*) AS total
    FROM tb_animal
    WHERE tb_situacao_animal = 'Em lactação'
";

$resultadoLactacao = $conexao->query($sqlLactacao);
$lactacao = $resultadoLactacao->fetch_assoc();
$totalLactacao = $lactacao['total'];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Início</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="modal.css">

    <script src="javaS.js"></script>
</head>

<body>

    <?php include 'menu.php'; ?>

    <?php include 'modal.php'; ?>

    <?php include 'modal_leite.php'; ?>

    <main>

        <!-- BANNER -->

        <section class="banner">

            <div class="banner-overlay"></div>

            <div class="banner-content">

                <h1>Bem vindo, produtor!</h1>

                <p>
                    Aqui está o resumo da sua propriedade hoje.
                </p>

                <div class="info-card">

                    <div class="info-item">

                        <div class="info-text">

                            <img
                                src="img/atividade.png"
                                alt=""
                                width="30"
                                height="30"
                            >

                            <span>Data</span>

                            <strong id="data">
                                <?php echo $dataFormatada; ?>
                            </strong>

                            <small id="dia-semana">
                                <?php echo $diaSem; ?>
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- AÇÕES RÁPIDAS -->

        <section class="acoes-rapidas">

            <div class="acoes-header">

                <img src="img/raio.png" width="24" alt="Ícone Ações">

                <h2>Ações rápidas</h2>

            </div>

            <div class="acoes-container">

                <button type="button" class="acao-btn" id="abrirModal">

                    <img src="img/mais.png" alt="Novo Animal" width="24">

                    <div>
                        <strong>Novo Animal</strong>
                        <p>Cadastrar novo bovino</p>
                    </div>

                </button>

                <button
                    type="button"
                    class="acao-btn"
                    id="abrirModalLeite"
                >

                    <img src="img/gota.png" alt="Registrar Leite" width="24">

                    <div>
                        <strong>Registrar Leite</strong>
                        <p>Registrar produção diária</p>
                    </div>

                </button>

                <a href="saude.php" class="acao-btn">

                    <img src="img/saude.png" alt="Registrar Saúde" width="24">

                    <div>
                        <strong>Registrar Saúde</strong>
                        <p>Vacinas, ocorrências, etc</p>
                    </div>

                </a>

                <a href="relatorios.php" class="acao-btn">

    <img
        src="img/relatorio.png"
        alt="Gerar Relatório"
        width="24"
    >

    <div>

        <strong>
            Gerar Relatório
        </strong>

        <p>
            Produção e saúde
        </p>

    </div>

</a>

            </div>

        </section>

        <!-- RESUMO DA PROPRIEDADE -->

        <section class="resumo">

            <div class="acoes-header">

                <img src="img/resumo.png" width="24" alt="Ícone Resumo">

                <h2>Resumo da propriedade</h2>

            </div>

            <section class="resumo-gado">

                <a href="rebanho.php" class="botao-resumo-gado">

                    <div class="icone-resumo-gado">
                        <img src="img/rebanho.png" alt="Total de animais">
                    </div>

                    <div class="numero-resumo-gado">
                        <?= $total ?>
                    </div>

                    <div class="nome-resumo-gado">
                        Total de Animais
                    </div>

                </a>

                <a href="#" class="botao-resumo-gado">

                    <div class="icone-resumo-gado">
                        <img src="img/caixinha.png" width="26" alt="Leite">
                    </div>

                    <div class="numero-resumo-gado">
                        <?= number_format($totalLeiteHoje, 1, ',', '.') ?>
                    </div>

                    <div class="nome-resumo-gado">
                        Litros Hoje
                    </div>

                </a>

                <a href="rebanho.php" class="botao-resumo-gado">

                    <div class="icone-resumo-gado">
                        <img src="img/vaca.png" alt="Vacas em Lactação">
                    </div>

                    <div class="numero-resumo-gado">
                        <?= $totalLactacao ?>
                    </div>

                    <div class="nome-resumo-gado">
                        Em Lactação
                    </div>

                </a>

                <a href="#container-alertas" class="botao-resumo-gado">

                    <div class="icone-resumo-gado">
                        <img src="img/sino.png" alt="Alertas">
                    </div>

                    <div class="numero-resumo-gado">
                        <?= $totalAlertas ?>
                    </div>

                    <div class="nome-resumo-gado">
                        Alertas
                    </div>

                </a>

            </section>

        </section>

        <!-- QUADROS DE ALERTAS -->

        <div class="container-alertas" id="container-alertas">

            <!-- ALERTAS DE SAÚDE -->

            <section class="quadro-alertas" id="quadro-alertas">

                <div class="alertas-titulo">

                    <div class="alertas-icone">
                        <img src="img/sino.png" alt="Alertas" width="22">
                    </div>

                    <div>
                        <h2>Alertas de Saúde</h2>

                        <p>
                            Acompanhe os cuidados que precisam de atenção.
                        </p>
                    </div>

                </div>

                <div class="alertas-lista">

                    <?php if (empty($alertas)): ?>

                        <div class="alertas-vazio">
                            <p>Nenhum alerta de saúde próximo.</p>
                            <small>Está tudo em dia!</small>
                        </div>

                    <?php else: ?>

                        <?php foreach ($alertas as $alerta): ?>

                            <?php
                            if ($alerta['dias'] <= 0) {
                                $classe = "alerta-vermelho";
                            } elseif ($alerta['dias'] == 1) {
                                $classe = "alerta-laranja";
                            } else {
                                $classe = "alerta-verde";
                            }
                            ?>

                            <div class="alerta-item <?= $classe ?>">

                                <div class="alerta-info">

                                    <div class="alerta-linha">
                                        <strong>
                                            <?= htmlspecialchars($alerta['titulo']) ?>
                                        </strong>
                                    </div>

                                    <p>
                                        <?= htmlspecialchars($alerta['animal']) ?>
                                        · Brinco:
                                        <?= htmlspecialchars($alerta['brinco']) ?>
                                    </p>

                                    <small>
                                        <?= htmlspecialchars($alerta['registro']) ?>
                                        · <?= $alerta['tipo'] === 'tratamento'
                                            ? 'Término previsto: '
                                            : 'Data: ' ?>
                                        <?= $alerta['data']->format('d/m/Y') ?>
                                    </small>

                                    <?php if ($alerta['em_tratamento']): ?>
                                        <small class="alerta-tratamento">
                                            Animal em tratamento até
                                            <?= $alerta['fim_tratamento']->format('d/m/Y') ?>
                                        </small>
                                    <?php endif; ?>

                                </div>

                                <form method="POST" action="home.php">

                                    <input
                                        type="hidden"
                                        name="id_saude"
                                        value="<?= (int)$alerta['id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="tipo_alerta"
                                        value="<?= htmlspecialchars($alerta['tipo']) ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="confirmar_alerta"
                                        value="1"
                                    >
                                        <?= htmlspecialchars($alerta['texto_botao']) ?>
                                    </button>

                                </form>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </section>

            <!-- ALERTAS DE ATIVIDADES -->

            <section class="quadro-alertas" id="quadro-alertas-atividades">

                <div class="alertas-titulo">

                    <div class="alertas-icone">
                        <img src="img/atividade.png" alt="Atividades" width="22">
                    </div>

                    <div>
                        <h2>Alertas de Atividades</h2>

                        <p>
                            Acompanhe as atividades que precisam de atenção.
                        </p>
                    </div>

                </div>

                <div class="alertas-lista">

                    <?php if (empty($alertasAtividades)): ?>

                        <div class="alertas-vazio">
                            <p>Nenhuma atividade pendente próxima.</p>
                            <small>Está tudo em dia!</small>
                        </div>

                    <?php else: ?>

                        <?php foreach ($alertasAtividades as $atividade): ?>

                            <?php
                            $dataAtividade = new DateTimeImmutable(
                                $atividade['tb_data_atividade']
                            );

                            $dias = (int)$hoje->diff($dataAtividade)->format('%r%a');

                            if ($dias < 0) {
                                $classe = "alerta-vermelho";
                                $textoData = "Atrasada";
                            } elseif ($dias == 0) {
                                $classe = "alerta-vermelho";
                                $textoData = "Hoje";
                            } elseif ($dias == 1) {
                                $classe = "alerta-laranja";
                                $textoData = "Amanhã";
                            } else {
                                $classe = "alerta-verde";
                                $textoData = "Em " . $dias . " dias";
                            }
                            ?>

                            <div class="alerta-item <?= $classe ?>">

                                <div class="alerta-info">

                                    <div class="alerta-linha">
                                        <strong>
                                            <?= htmlspecialchars($atividade['tb_titulo_atividade']) ?>
                                        </strong>
                                    </div>

                                    <p>
                                        <?= htmlspecialchars($atividade['tb_categoria_atividade']) ?>

                                        <?php if (!empty($atividade['tb_nome_animal'])): ?>
                                            · <?= htmlspecialchars($atividade['tb_nome_animal']) ?>
                                            · Brinco:
                                            <?= htmlspecialchars($atividade['tb_brinco_animal']) ?>
                                        <?php else: ?>
                                            · Atividade geral
                                        <?php endif; ?>
                                    </p>

                                    <small>
                                        <?= $dataAtividade->format('d/m/Y') ?>

                                        <?php if (!empty($atividade['tb_hora_atividade'])): ?>
                                            · <?= date('H:i', strtotime($atividade['tb_hora_atividade'])) ?>
                                        <?php endif; ?>

                                        · <?= $textoData ?>
                                    </small>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </section>

        </div>

    </main>

</body>
</html>
