<?php
session_start();

include_once('conexao.php');
include_once('data.php');

$id_produtor = null;

if (isset($_SESSION['usuario'])) {

    $email = $_SESSION['usuario'];

    $sql = "SELECT tb_id_produtor_rural
            FROM tb_produtor_rural
            WHERE tb_email_produtor_rural = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($produtor = $resultado->fetch_assoc()) {
        $id_produtor = $produtor['tb_id_produtor_rural'];
    }
}

if ($id_produtor === null) {
    die("Produtor não encontrado. Faça login novamente ou cadastre um produtor.");
}

// cadastrar atividade

if (isset($_POST['nova_atividade'])) {

    $titulo = trim($_POST['tb_titulo_atividade']);
    $descricao = trim($_POST['tb_desc_atividade']);
    $categoria = $_POST['tb_categoria_atividade'];
    $data = $_POST['tb_data_atividade'];
    $hora = !empty($_POST['tb_hora_atividade']) ? $_POST['tb_hora_atividade'] : null;

    $animal = !empty($_POST['fk_tb_animal_tb_id_animal'])
        ? (int) $_POST['fk_tb_animal_tb_id_animal']
        : null;

    if ($titulo == "" || $categoria == "" || $data == "") {
        echo "<script>
            alert('Preencha os campos obrigatórios.');
            window.history.back();
        </script>";
        exit;
    }

    $stmt = $conexao->prepare("
        INSERT INTO tb_atividade (
            tb_titulo_atividade,
            tb_desc_atividade,
            tb_categoria_atividade,
            tb_data_atividade,
            tb_hora_atividade,
            tb_status_atividade,
            fk_tb_produtor_rural_tb_id_produtor_rural,
            fk_tb_animal_tb_id_animal
        )
        VALUES (?, ?, ?, ?, ?, 'Pendente', ?, ?)
    ");

    $stmt->bind_param(
        "sssssii",
        $titulo,
        $descricao,
        $categoria,
        $data,
        $hora,
        $id_produtor,
        $animal
    );

    if ($stmt->execute()) {
        echo "<script>
            alert('Atividade cadastrada com sucesso!');
            window.location.href='atividade.php?mes=' + (new URLSearchParams(window.location.search).get('mes') || new Date().getMonth() + 1) + '&ano=' + (new URLSearchParams(window.location.search).get('ano') || new Date().getFullYear());
        </script>";
        exit;
    }

    echo "<script>alert('Erro ao cadastrar atividade.');</script>";
    $stmt->close();
}


// concluir atividade

if (isset($_POST['concluir_atividade'])) {

    $id = (int) $_POST['tb_id_atividade'];

    $stmt = $conexao->prepare("
        UPDATE tb_atividade
        SET tb_status_atividade = 'Concluída'
        WHERE tb_id_atividade = ?
        AND fk_tb_produtor_rural_tb_id_produtor_rural = ?
    ");
    $stmt->bind_param("ii", $id, $id_produtor);
    $stmt->execute();
    $stmt->close();

    $mesVolta = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('m');
    $anoVolta = isset($_GET['ano']) ? (int) $_GET['ano'] : (int) date('Y');
    header("Location: atividade.php?mes=" . $mesVolta . "&ano=" . $anoVolta);
    exit;
}


// reabrir atividade

if (isset($_POST['reabrir_atividade'])) {

    $id = (int) $_POST['tb_id_atividade'];

    $stmt = $conexao->prepare("
        UPDATE tb_atividade
        SET tb_status_atividade = 'Pendente'
        WHERE tb_id_atividade = ?
        AND fk_tb_produtor_rural_tb_id_produtor_rural = ?
    ");

    $stmt->bind_param("ii", $id, $id_produtor);
    $stmt->execute();
    $stmt->close();

    $mesVolta = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('m');
    $anoVolta = isset($_GET['ano']) ? (int) $_GET['ano'] : (int) date('Y');
    header("Location: atividade.php?mes=" . $mesVolta . "&ano=" . $anoVolta);
    exit;
}


// excluir atividade

if (isset($_POST['excluir_atividade'])) {

    $id = (int) $_POST['tb_id_atividade'];

    $stmt = $conexao->prepare("
        DELETE FROM tb_atividade
        WHERE tb_id_atividade = ?
        AND fk_tb_produtor_rural_tb_id_produtor_rural = ?
    ");

    $stmt->bind_param("ii", $id, $id_produtor);
    $stmt->execute();
    $stmt->close();

    $mesVolta = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('m');
    $anoVolta = isset($_GET['ano']) ? (int) $_GET['ano'] : (int) date('Y');
    header("Location: atividade.php?mes=" . $mesVolta . "&ano=" . $anoVolta);
    exit;
}


//calendario

$mes = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('m');
$ano = isset($_GET['ano']) ? (int) $_GET['ano'] : (int) date('Y');
$filtroAtual = isset($_GET['filtro']) && in_array($_GET['filtro'], ['total', 'pendente', 'concluida'], true)
    ? $_GET['filtro']
    : 'total';

if ($mes < 1) {
    $mes = 12;
    $ano--;
}

if ($mes > 12) {
    $mes = 1;
    $ano++;
}

$primeiroDia = new DateTime("$ano-$mes-01");
$quantidadeDias = (int) $primeiroDia->format('t');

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

$nomeMes = $meses[$mes];


// contadores de atividades
function contarAtividades($conexao, $id_produtor, $condicao)
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM tb_atividade
        WHERE fk_tb_produtor_rural_tb_id_produtor_rural = ?
        $condicao
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id_produtor);
    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()['total'];

    $stmt->close();

    return (int) $total;
}

$concluidasHoje = contarAtividades(
    $conexao,
    $id_produtor,
    "AND tb_data_atividade = CURDATE()
     AND tb_status_atividade = 'Concluída'"
);

$pendentesHoje = contarAtividades(
    $conexao,
    $id_produtor,
    "AND tb_data_atividade = CURDATE()
     AND tb_status_atividade = 'Pendente'"
);

$programadas = contarAtividades(
    $conexao,
    $id_produtor,
    "AND tb_data_atividade > CURDATE()
     AND tb_data_atividade <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
     AND tb_status_atividade != 'Concluída'"
);

$stmt = $conexao->prepare("
    SELECT COUNT(*) AS total
    FROM tb_atividade
    WHERE fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND MONTH(tb_data_atividade) = ?
    AND YEAR(tb_data_atividade) = ?
");

$stmt->bind_param("iii", $id_produtor, $mes, $ano);
$stmt->execute();

$totalMes = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


// resumo do mês

$stmt = $conexao->prepare("
    SELECT
        COALESCE(SUM(tb_status_atividade = 'Concluída'), 0) AS concluidas,
        COALESCE(SUM(
            tb_status_atividade = 'Pendente'
            AND tb_data_atividade <= CURDATE()
        ), 0) AS pendentes,
        COALESCE(SUM(
            tb_status_atividade = 'Pendente'
            AND tb_data_atividade > CURDATE()
        ), 0) AS programadas
    FROM tb_atividade
    WHERE fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND MONTH(tb_data_atividade) = ?
    AND YEAR(tb_data_atividade) = ?
");

$stmt->bind_param("iii", $id_produtor, $mes, $ano);
$stmt->execute();

$resumoMes = $stmt->get_result()->fetch_assoc();

$concluidasMes = (int) $resumoMes['concluidas'];
$pendentesMes = (int) $resumoMes['pendentes'];
$programadasMes = (int) $resumoMes['programadas'];

$stmt->close();


// atividades de hoje

$stmt = $conexao->prepare("
    SELECT
        a.*,
        an.tb_nome_animal,
        an.tb_brinco_animal
    FROM tb_atividade a
    LEFT JOIN tb_animal an
        ON a.fk_tb_animal_tb_id_animal = an.tb_id_animal
    WHERE a.fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND a.tb_data_atividade = CURDATE()
    ORDER BY
        CASE
            WHEN a.tb_hora_atividade IS NULL THEN 1
            ELSE 0
        END,
        a.tb_hora_atividade ASC
");

$stmt->bind_param("i", $id_produtor);
$stmt->execute();
$atividadesHoje = $stmt->get_result();


// próximas atividades

$stmt = $conexao->prepare("
    SELECT
        a.*,
        an.tb_nome_animal,
        an.tb_brinco_animal
    FROM tb_atividade a
    LEFT JOIN tb_animal an
        ON a.fk_tb_animal_tb_id_animal = an.tb_id_animal
    WHERE a.fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND a.tb_data_atividade > CURDATE()
    AND a.tb_status_atividade != 'Concluída'
    ORDER BY a.tb_data_atividade ASC, a.tb_hora_atividade ASC
    LIMIT 10
");

$stmt->bind_param("i", $id_produtor);
$stmt->execute();
$proximas = $stmt->get_result();


// atividades do calendário

$atividadesCalendario = [];

$stmt = $conexao->prepare("
    SELECT
        tb_id_atividade,
        tb_titulo_atividade,
        tb_categoria_atividade,
        tb_data_atividade,
        tb_status_atividade
    FROM tb_atividade
    WHERE fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND MONTH(tb_data_atividade) = ?
    AND YEAR(tb_data_atividade) = ?
");

$stmt->bind_param("iii", $id_produtor, $mes, $ano);
$stmt->execute();

$resultado = $stmt->get_result();

while ($atividade = $resultado->fetch_assoc()) {

    $dia = (int) date('j', strtotime($atividade['tb_data_atividade']));

    $atividadesCalendario[$dia][] = $atividade;
}

$stmt->close();


// lista de animais

$sql_animais = "
    SELECT tb_id_animal, tb_nome_animal, tb_brinco_animal
    FROM tb_animal
    ORDER BY tb_brinco_animal ASC
";

$resultadoAnimais = $conexao->query($sql_animais);

$animais = $resultadoAnimais->fetch_all(MYSQLI_ASSOC);

// lista de atividades
$stmt = $conexao->prepare("
    SELECT a.*, an.tb_nome_animal, an.tb_brinco_animal
    FROM tb_atividade a
    LEFT JOIN tb_animal an
        ON a.fk_tb_animal_tb_id_animal = an.tb_id_animal
    WHERE a.fk_tb_produtor_rural_tb_id_produtor_rural = ?
    AND MONTH(a.tb_data_atividade) = ?
    AND YEAR(a.tb_data_atividade) = ?
    ORDER BY
        a.tb_data_atividade ASC,
        CASE WHEN a.tb_hora_atividade IS NULL THEN 1 ELSE 0 END,
        a.tb_hora_atividade ASC
");
$stmt->bind_param("iii", $id_produtor, $mes, $ano);
$stmt->execute();
$todasAtividades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$totalAtividadesLista = count($todasAtividades);
$totalPendentesLista = 0;
$totalConcluidasLista = 0;

foreach ($todasAtividades as $itemLista) {
    if ($itemLista['tb_status_atividade'] === 'Concluída') {
        $totalConcluidasLista++;
    } else {
        $totalPendentesLista++;
    }
}



// opçoes visuais das categorias

function classeCategoria($categoria)
{
    $classes = [
        'Secagem da vaca' => 'categoria-secagem',
        'Pulverização' => 'categoria-pulverizacao',
        'Vacina Antirrábica' => 'categoria-vacinaAnti',
        'Vacina Reprodução' => 'categoria-vacinaRepro',
        'Alimentação' => 'categoria-alimentacao',
        'Limpeza' => 'categoria-limpeza',
        'Outro' => 'categoria-outro'
    ];

    return $classes[$categoria] ?? 'categoria-outro';
}

function iconeCategoria($categoria)
{
    $icones = [
        'Secagem da vaca' => 'fa-cow',
        'Pulverização' => 'fa-spray-can',
        'Vacina Antirrábica' => 'fa-syringe',
        'Vacina Reprodução' => 'fa-syringe',
        'Alimentação' => 'fa-wheat-awn',
        'Limpeza' => 'fa-broom',
        'Outro' => 'fa-clipboard-list'
    ];

    return $icones[$categoria] ?? 'fa-clipboard-list';
}


// navegação entre meses

$mesAnterior = $mes - 1;
$anoAnterior = $ano;

if ($mesAnterior < 1) {
    $mesAnterior = 12;
    $anoAnterior--;
}

$mesProximo = $mes + 1;
$anoProximo = $ano;

if ($mesProximo > 12) {
    $mesProximo = 1;
    $anoProximo++;
}

?>
