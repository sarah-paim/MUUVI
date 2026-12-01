<?php
include_once("conexao.php");
include_once("menu.php");

$idAnimal = $_GET['id'] ?? null;

if (!$idAnimal) {
    die("Animal não encontrado.");
}

$sql = "SELECT * FROM tb_animal WHERE tb_id_animal = ?";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $idAnimal);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$animal = mysqli_fetch_assoc($resultado);

if (!$animal) {
    die("Animal não encontrado.");
}

$sqlDados = "SELECT * FROM tb_dados_animal WHERE id_animal = ?";
$stmtDados = mysqli_prepare($conexao, $sqlDados);

mysqli_stmt_bind_param($stmtDados, "i", $idAnimal);
mysqli_stmt_execute($stmtDados);

$resultadoDados = mysqli_stmt_get_result($stmtDados);
$dadosAnimal = mysqli_fetch_assoc($resultadoDados);

// prepara os meses do histórico de peso
$idAnimal = $animal['tb_id_animal'];

$inicioPeriodo = new DateTime('first day of this month');
$inicioPeriodo->modify('-5 months');

$sqlPesagens = "SELECT peso, data_pesagem
                FROM tb_historico_peso
                WHERE id_animal = ?
                AND data_pesagem >= ?
                ORDER BY data_pesagem ASC";

$stmtPesagens = mysqli_prepare($conexao, $sqlPesagens);

$dataInicio = $inicioPeriodo->format('Y-m-d');

mysqli_stmt_bind_param($stmtPesagens, "is", $idAnimal, $dataInicio);
mysqli_stmt_execute($stmtPesagens);

$resultadoPesagens = mysqli_stmt_get_result($stmtPesagens);

$pesagensPorMes = [];

while ($pesagem = mysqli_fetch_assoc($resultadoPesagens)) {
    $mes = date('Y-m', strtotime($pesagem['data_pesagem']));

    // usa a última pesagem do mês
    $pesagensPorMes[$mes] = $pesagem['peso'];
}

$meses = [
    1 => 'Janeiro',
    2 => 'Fevereiro',
    3 => 'Março',
    4 => 'Abril',
    5 => 'Maio',
    6 => 'Junho',
    7 => 'Julho',
    8 => 'Agosto',
    9 => 'Setembro',
    10 => 'Outubro',
    11 => 'Novembro',
    12 => 'Dezembro'
];

$labelsGrafico = [];
$pesosGrafico = [];

$mesAtual = clone $inicioPeriodo;

// dados do gráfico de leite

$labelsLeite = [];
$dadosLeite = [];

$sqlLeite = "
SELECT
    tb_data_coleta_leite,
    SUM(tb_qnt_leite) AS total_leite
FROM tb_leite
WHERE fk_tb_animal_tb_id_animal = ?
AND tb_data_coleta_leite >= ?
GROUP BY tb_data_coleta_leite
ORDER BY tb_data_coleta_leite ASC
";

$stmtLeite = mysqli_prepare(
    $conexao,
    $sqlLeite
);

mysqli_stmt_bind_param(
    $stmtLeite,
    "is",
    $idAnimal,
    $dataInicio
);

mysqli_stmt_execute($stmtLeite);

$resultadoLeite =
    mysqli_stmt_get_result($stmtLeite);

while ($linha = mysqli_fetch_assoc($resultadoLeite)) {

    $labelsLeite[] =
        date(
            'd/m',
            strtotime($linha['tb_data_coleta_leite'])
        );

    $dadosLeite[] =
        (float)$linha['total_leite'];
}

$totalLeite = array_sum($dadosLeite);

for ($i = 0; $i < 6; $i++) {
    $chaveMes = $mesAtual->format('Y-m');

    $labelsGrafico[] = $meses[(int)$mesAtual->format('n')];

    $pesosGrafico[] = $pesagensPorMes[$chaveMes] ?? null;

    $mesAtual->modify('+1 month');
}

// histórico de pesagem

$sqlHistorico = "SELECT id_pesagem, peso, data_pesagem
                 FROM tb_historico_peso
                 WHERE id_animal = ?
                 ORDER BY data_pesagem DESC";

$stmtHistorico = mysqli_prepare($conexao, $sqlHistorico);

mysqli_stmt_bind_param(
    $stmtHistorico,
    "i",
    $animal['tb_id_animal']
);

mysqli_stmt_execute($stmtHistorico);

$resultadoHistorico = mysqli_stmt_get_result($stmtHistorico);

// histórico de leite

$sqlHistoricoLeite = "
SELECT
    tb_id_leite,
    tb_qnt_leite,
    tb_data_coleta_leite,
    tb_obs_leite
FROM tb_leite
WHERE fk_tb_animal_tb_id_animal = ?
ORDER BY tb_data_coleta_leite DESC
";

$stmtHistoricoLeite = mysqli_prepare(
    $conexao,
    $sqlHistoricoLeite
);

mysqli_stmt_bind_param(
    $stmtHistoricoLeite,
    "i",
    $idAnimal
);

mysqli_stmt_execute(
    $stmtHistoricoLeite
);

$resultadoHistoricoLeite =
    mysqli_stmt_get_result(
        $stmtHistoricoLeite
    );

$historicoLeite =
    mysqli_fetch_all(
        $resultadoHistoricoLeite,
        MYSQLI_ASSOC
    );

?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="styleperfilrebanho.css?v=<?php echo time(); ?>">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main class="perfil-conteudo">

    <!-- CABEÇALHO -->
    <section class="perfil-header">

        <div class="perfil-titulo">

            <img src="img/rebanho.png" alt="Ícone Rebanho">

            <div>
                <h1>Identificação individual</h1>
                <p>Visualize e gerencie as informações do animal</p>
            </div>

       <div class="botoes-header">

    <button class="botao-relatorios-saude">
<a
    href="relatoriosaudeind.php?id=<?= $animal['tb_id_animal'] ?>"
    class="botao-relatorios-saude">
    Saúde
</a>
    </button>

    <button class="botao-adicionar-dados" onclick="abrirFormulario()">
        Adicionar dados
    </button>

       </div>

    </section>

    <!-- INFORMAÇÕES PRINCIPAIS -->
    <section class="animal-principal">

    <!--foto-->
        <div class="foto-principal">
    <?php if (!empty($animal['tb_foto_animal'])): ?>
        <img src="data:image/jpeg;base64,<?= base64_encode($animal['tb_foto_animal']); ?>" alt="Foto Animal">
    <?php else: ?>
        <img src="img/placeholder.png" alt="Foto Animal">
    <?php endif; ?>
</div>


        <div class="informacoes-animal">

            <div class="nome-animal">

               <h2><?= htmlspecialchars($animal['tb_nome_animal']) ?></h2>

            <span>
                <?= htmlspecialchars($animal['tb_brinco_animal']) ?>
            </span>

            </div>


            <div class="dados-animal">

                <div>
                 <small>Raça</small>
                    <strong>
                      <?= htmlspecialchars($animal['tb_raca_animal']) ?>
                    </strong>
                </div>

                <div>
                  <small>Categoria</small>
                    <strong>
                      <?= htmlspecialchars($animal['tb_categoria_animal']) ?>
                    </strong>
                </div>

                <div>
                    <small>Data de nascimento</small>
                   <strong>
                     <?= date('d/m/Y', strtotime($animal['tb_data_nasc'])) ?>
                    </strong>
                </div>

                <div>
                  <small>Peso atual</small>
                    <strong>
                      <?= $animal['tb_peso_animal'] !== null
                       ? number_format($animal['tb_peso_animal'], 2, ',', '.') . ' kg'
                       : 'Não informado'
                      ?>
                    </strong>
                </div>

                <div>
                   <small>Proprietário</small>
                   <strong><?= htmlspecialchars($dadosAnimal['proprietario'] ?? '') ?></strong>
                </div>

                <div>
                   <small>Lote</small>
                   <strong><?= htmlspecialchars($dadosAnimal['lote'] ?? '') ?></strong>
                </div>

                <div>
                  <small>Localização</small>
                  <strong><?= htmlspecialchars($dadosAnimal['localizacao'] ?? '') ?></strong>
                </div>

            </div>

        </div>

    </section>

    <!-- GRÁFICOS -->

  <section class="informacoes-centrais">


        <!-- HISTÓRICO DE PESAGEM -->
        <div class="card-perfil grafico-card">

            <div class="card-historico-pesagem">
                <h3>Histórico de pesagem</h3>

                <button class="btn-adicionar-pesagem" onclick="abrirPesagem()">
                        + Adicionar pesagem
                </button>

                <button class="btn-editar-historico" type="button" onclick="abrirHistorico()">
                    Editar histórico
                </button>

                <div class="grafico-container">
                    <canvas id="graficoPesagem"> </canvas>
                    <script>
                            const meses = <?= json_encode($labelsGrafico) ?>;
                            const pesos = <?= json_encode($pesosGrafico) ?>;

                            const ctx = document.getElementById('graficoPesagem');

                            new Chart(ctx, {
                                type: 'line',

                                data: {
                                    labels: meses,

                                    datasets: [{
                                        label: 'Peso (kg)',
                                        data: pesos,
                                        borderColor: '#8B9B65',
                                        backgroundColor: 'rgba(139, 155, 101, 0.15)',
                                        borderWidth: 2,
                                        tension: 0.3,
                                        spanGaps: false
                                    }]
                                },

                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,

                                    scales: {
                                        y: {
                                            beginAtZero: false,
                                            title: {
                                                display: true,
                                                text: 'Peso (kg)'
                                            }
                                        }
                                    }
                                }
                            });
                        </script>
                </div>
            </div>            
        </div>

        <!-- MODAL C HISTORICO DE PESAGENS-->

        <div id="modal-historico" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">
            <h2>Histórico de pesagens</h2>

            <button type="button" onclick="fecharHistorico()">x</button>
        </div>

        <?php
        $historicoPesagens = mysqli_fetch_all(
            $resultadoHistorico,
            MYSQLI_ASSOC
        );
        ?>

        <?php if (count($historicoPesagens) > 0): ?>

            <?php foreach ($historicoPesagens as $pesagem): ?>

                <div class="item-pesagem">

                    <p>
                        Data: <?= date('d/m/Y', strtotime($pesagem['data_pesagem'])) ?>
                    </p>

                    <p>
                        Peso: <?= htmlspecialchars($pesagem['peso']) ?> kg
                    </p>

                    <button
                        type="button"
                        onclick="editarRegistro(
                            '<?= $pesagem['id_pesagem'] ?>',
                            '<?= $pesagem['data_pesagem'] ?>',
                            '<?= $pesagem['peso'] ?>'
                        )"
                    >
                        Editar
                    </button>

                    <form
                        action="excluirpesagem.php"
                        method="POST"
                        onsubmit="return confirm('Deseja excluir esta pesagem?')"
                    >
                        <input
                            type="hidden"
                            name="id_pesagem"
                            value="<?= $pesagem['id_pesagem'] ?>"
                        >

                        <input
                            type="hidden"
                            name="id_animal"
                            value="<?= $animal['tb_id_animal'] ?>"
                        >

                        <button type="submit">Excluir</button>
                    </form>

                </div>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Nenhuma pesagem cadastrada para este animal.</p>

        <?php endif; ?>


        <!-- FORMULÁRIO DE EDIÇÃO -->

        <div id="form-editar-pesagem" style="display: none;">

            <h3>Editar pesagem</h3>

            <form action="atualizarpesagem.php" method="POST">

                <input
                    type="hidden"
                    name="id_pesagem"
                    id="editar-id-pesagem"
                >

                <input
                    type="hidden"
                    name="id_animal"
                    value="<?= $animal['tb_id_animal'] ?>"
                >

                <div class="campo-modal">
                    <label>Data da pesagem</label>

                    <input
                        type="date"
                        name="data_pesagem"
                        id="editar-data-pesagem"
                        required
                    >
                </div>

                <div class="campo-modal">
                    <label>Peso (kg)</label>

                    <input
                        type="number"
                        name="peso"
                        id="editar-peso-pesagem"
                        step="0.01"
                        min="0.01"
                        required
                    >
                </div>

                <button type="submit" class="botao-salvar-dados">
                    Salvar alterações
                </button>

            </form>

        </div>

    </div>
</div>

    <!-- MODAL DAS PESAgENS-->
     <div id="modal-pesagem" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">

            <h2>Nova pesagem</h2>

            <button type="button" onclick="fecharPesagem()">
                x
            </button>

        </div>

        <form action="salvarpesagem.php" method="POST">

            <input
                type="hidden"
                name="id_animal"
                value="<?= $animal['tb_id_animal'] ?>"
            >

            <div class="campo-modal">

                <label>Data da pesagem</label>

                <input
                    type="date"
                    name="data_pesagem"
                    required
                >

            </div>

            <div class="campo-modal">

                <label>Peso (kg)</label>

                <input
                    type="number"
                    name="peso"
                    step="0.01"
                    min="0.01"
                    required
                >

            </div>

            <button type="submit" class="botao-salvar-dados">
                Salvar pesagem
            </button>

        </form>

    </div>

</div>

<div id="modal-leite" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">

            <h2>
                Registrar leite
            </h2>

            <button
                type="button"
                onclick="fecharLeite()"
            >
                x
            </button>

        </div>

        <form
            action="cadastrar_leite.php"
            method="POST"
        >

            <input
                type="hidden"
                name="id_animal"
                value="<?= $animal['tb_id_animal'] ?>"
            >

            <div class="campo-modal">

                <label>
                    Data da coleta
                </label>

                <input
                    type="date"
                    name="data_coleta"
                    value="<?= date('Y-m-d') ?>"
                    required
                >

            </div>

            <div class="campo-modal">

                <label>
                    Quantidade (L)
                </label>

                <input
                    type="number"
                    name="qnt_leite"
                    step="0.01"
                    min="0.01"
                    required
                >

            </div>

            <div class="campo-modal">

                <label>
                    Observação
                </label>

                <input
                    type="text"
                    name="obs_leite"
                >

            </div>

            <button
                type="submit"
                class="botao-salvar-dados"
            >
                Salvar produção
            </button>

        </form>

    </div>

</div>

<div id="modal-historico-leite" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">

            <h2>
                Histórico de leite
            </h2>

            <button
                type="button"
                onclick="fecharHistoricoLeite()"
            >
                x
            </button>

        </div>

        <?php if(count($historicoLeite) > 0): ?>

            <?php foreach($historicoLeite as $leite): ?>

                <div class="item-pesagem">

    <div>

        <p>
            <strong>
                <?= date(
                    'd/m/Y',
                    strtotime(
                        $leite['tb_data_coleta_leite']
                    )
                ) ?>
            </strong>
        </p>

        <p>
            <?= number_format(
                $leite['tb_qnt_leite'],
                1,
                ',',
                '.'
            ) ?> L
        </p>

        <?php if(
            !empty($leite['tb_obs_leite'])
        ): ?>

            <small>
                <?= htmlspecialchars(
                    $leite['tb_obs_leite']
                ) ?>
            </small>

        <?php endif; ?>

    </div>

    <div>

        <button
            type="button"
        >
            Editar
        </button>

        <form
    action="excluirleite.php"
    method="POST"
    onsubmit="return confirm(
        'Deseja excluir este registro?'
    )"
>

    <input
        type="hidden"
        name="id_leite"
        value="<?= $leite['tb_id_leite'] ?>"
    >

    <input
        type="hidden"
        name="id_animal"
        value="<?= $animal['tb_id_animal'] ?>"
    >

    <button type="submit">
        Excluir
    </button>

</form>

    </div>

</div>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <p>
                Nenhum registro de leite encontrado.
            </p>

        <?php endif; ?>

    </div>

</div>

<!-- PRODUÇÃO DE LEITE -->

<div class="card-perfil grafico-card">

    <div class="card-historico-pesagem">

        <h3>Produção de leite</h3>

<button
    class="btn-adicionar-pesagem"
    onclick="abrirLeite()"
>
    + Registrar leite
</button>

<button
    class="btn-editar-historico"
    type="button"
    onclick="abrirHistoricoLeite()"
>
    Editar histórico
</button>

<p class="total-leite">
    Total produzido:
    <strong><?= $totalLeite ?> L</strong>
</p>

    <div class="grafico-container">
    <canvas id="graficoLeite"></canvas>
</div>

<script>

const datasLeite =
    <?= json_encode($labelsLeite) ?>;

const producaoLeite =
    <?= json_encode($dadosLeite) ?>;

const ctxLeite =
    document.getElementById('graficoLeite');

new Chart(ctxLeite, {

    type: 'line',

    data: {

        labels: datasLeite,

        datasets: [{
            label: 'Produção de leite (L)',
            data: producaoLeite,
            borderColor: '#8B9B65',
            backgroundColor:'rgba(139, 155, 101, 0.15)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#1E5631',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
        }]

    },

       options: {

    responsive: true,
    maintainAspectRatio: false,

    scales: {

        y: {

            beginAtZero: true,

            title: {
                display: true,
                text: 'Litros'
            }

        }

    },

    plugins: {

        tooltip: {

            callbacks: {

                label: function(context) {
                    return context.raw + ' litros';
                }

            }

        }

    }

}
});

</script>

<script>

console.log(datasLeite);
console.log(producaoLeite);

</script>

        </div>

    </div>

</div>

    </section>


    <!-- PARTE INFERIOR -->
    <section class="informacoes-inferiores">


        <!-- STATUS REPRODUTIVO -->
        <div class="card-perfil reproducao">

            <div class="titulo-card">

                <h3>Status reprodutivo</h3>
                <br>

                <span class="icone-card">♡</span>

            </div>

           <?php if (!empty($dadosAnimal['status_reprodutivo'])): ?>

            <div class="status-prenha">
            <?= htmlspecialchars($dadosAnimal['status_reprodutivo']) ?>
            </div>

            <?php endif; ?>

            <div class="dados-reproducao">

                <div>
                    <small>Data de concepção</small>
                <strong>
                   <?php
                   if (!empty($dadosAnimal['data_concepcao'])) {
                   echo date('d/m/Y', strtotime($dadosAnimal['data_concepcao']));
                   }
                   ?>
                </strong>
                </div>

                <div>
                    <small>Previsão do parto</small>

                <strong>
                   <?php
                   if (!empty($dadosAnimal['previsao_parto'])) {
                   echo date('d/m/Y', strtotime($dadosAnimal['previsao_parto']));
                   }
                   ?>
                </strong>
                </div>

                <div>
                    <small>Reprodutor</small>
                <strong><?= htmlspecialchars($dadosAnimal['reprodutor'] ?? '') ?></strong>
                </div>

            </div>
        </div>

        <!-- OBSERVAÇÕES -->
       <div class="card-perfil observacoes">

    <div class="titulo-card">
        <h3>Observações</h3>
        <span class="icone-card">▣</span>
    </div>

    
<div class="observacao-conteudo">

    <p>
        <?= htmlspecialchars($animal['tb_obs_animal'] ?? 'Nenhuma observação cadastrada.') ?>
    </p>

    <button class="botao-observacao" onclick="abrirFormularioObservacao()">
        Adicionar
    </button>

</div>

    </section>

    <div id="formulario-dados" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">
            <h2>Adicionar dados</h2>

            <button type="button" onclick="fecharFormulario()">
                ×
            </button>
        </div>

  
<form action="salvardadosanimal.php" method="POST">

    <input
        type="hidden"
        name="id_animal"
        value="<?= $animal['tb_id_animal'] ?>"
    >

    <div class="campo-modal">
        <label>Proprietário</label>
        <input
            type="text"
            name="proprietario"
            value="<?= htmlspecialchars($dadosAnimal['proprietario'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="campo-modal">
        <label>Lote</label>
        <input
            type="text"
            name="lote"
            value="<?= htmlspecialchars($dadosAnimal['lote'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="campo-modal">
        <label>Localização</label>
        <input
            type="text"
            name="localizacao"
            value="<?= htmlspecialchars($dadosAnimal['localizacao'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <div class="campo-modal">
        <label>Status reprodutivo</label>
        <select name="status_reprodutivo">

            <option value="">Selecione</option>

            <option value="Vazia" <?= ($dadosAnimal['status_reprodutivo'] ?? '') == 'Vazia' ? 'selected' : '' ?>>
                Vazia
            </option>

            <option value="Prenha" <?= ($dadosAnimal['status_reprodutivo'] ?? '') == 'Prenha' ? 'selected' : '' ?>>
                Prenha
            </option>

            <option value="Em lactação" <?= ($dadosAnimal['status_reprodutivo'] ?? '') == 'Em lactação' ? 'selected' : '' ?>>
                Em lactação
            </option>

            <option value="Seca" <?= ($dadosAnimal['status_reprodutivo'] ?? '') == 'Seca' ? 'selected' : '' ?>>
                Seca
            </option>

        </select>
    </div>

    <div class="campo-modal">
        <label>Data de concepção</label>
        <input
            type="date"
            name="data_concepcao"
            value="<?= htmlspecialchars($dadosAnimal['data_concepcao'] ?? '') ?>"
        >
    </div>

    <div class="campo-modal">
        <label>Previsão do parto</label>
        <input
            type="date"
            name="previsao_parto"
            value="<?= htmlspecialchars($dadosAnimal['previsao_parto'] ?? '') ?>"
        >
    </div>

    <div class="campo-modal">
        <label>Reprodutor</label>
        <input
            type="text"
            name="reprodutor"
            value="<?= htmlspecialchars($dadosAnimal['reprodutor'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <button type="submit" class="botao-salvar-dados">
        Salvar dados
    </button>

</form>

        <script>
function abrirFormulario() {
    document.getElementById("formulario-dados").style.display = "flex";
}

function fecharFormulario() {
    document.getElementById("formulario-dados").style.display = "none";
}

function abrirPesagem() {
    const modal = document.getElementById("modal-pesagem");

    if (modal) {
        modal.style.display = "flex";
    }
}

function fecharPesagem() {
    const modal = document.getElementById("modal-pesagem");

    if (modal) {
        modal.style.display = "none";
    }
}

function abrirHistorico() {
    document.getElementById("modal-historico").style.display = "flex";
}

function fecharHistorico() {
    document.getElementById("modal-historico").style.display = "none";
    document.getElementById("form-editar-pesagem").style.display = "none";
}

function editarRegistro(id, data, peso) {
    document.getElementById("form-editar-pesagem").style.display = "block";

    document.getElementById("editar-id-pesagem").value = id;
    document.getElementById("editar-data-pesagem").value = data;
    document.getElementById("editar-peso-pesagem").value = peso;
}

function abrirFormularioObservacao() {
    document.getElementById("formulario-observacao").style.display = "flex";
}

function fecharFormularioObservacao() {
    document.getElementById("formulario-observacao").style.display = "none";
}

function abrirLeite() {

    const modal =
        document.getElementById(
            "modal-leite"
        );

    if (modal) {
        modal.style.display = "flex";
    }

}

function abrirHistoricoLeite() {

    document.getElementById(
        "modal-historico-leite"
    ).style.display = "flex";

}

function fecharLeite() {

    const modal =
        document.getElementById(
            "modal-leite"
        );

    if (modal) {
        modal.style.display = "none";
    }

}

function fecharHistoricoLeite() {

    document.getElementById(
        "modal-historico-leite"
    ).style.display = "none";

}

</script>

    </div>
</div>


<!-- MODAL DE OBSERVAÇÕES -->

<div id="formulario-observacao" class="modal-dados">

    <div class="conteudo-modal">

        <div class="cabecalho-modal">

            <h2>Adicionar observação</h2>

            <button type="button" onclick="fecharFormularioObservacao()">
                ×
            </button>

        </div>

        <form action="salvarobservacao.php" method="POST">

            <input
                type="hidden"
                name="id_animal"
                value="<?= $animal['tb_id_animal'] ?>"
            >

            <div class="campo-modal campo-observacao">

                <label>Observação do animal</label>

                <textarea
                    name="observacao"
                    rows="5"
                    placeholder="Digite uma observação sobre o animal..."
                ><?= htmlspecialchars($animal['tb_obs_animal'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            </div>

            <button type="submit" class="botao-salvar-dados">
                Salvar observação
            </button>

        </form>

    </div>

</div>

    <div class="voltar-relatorio">

        <a href="rebanho.php?id=<?= $animal['tb_id_animal'] ?>">
            ← &nbsp; Voltar para o rebanho
        </a>

    </div>

</main>