<?php

include_once('conexao.php');

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'dompdf/autoload.inc.php';

$tipoRelatorio = $_POST['tipo_relatorio'] ?? '';
$dataInicio    = $_POST['data_inicio'] ?? '';
$dataFinal     = $_POST['data_final'] ?? '';
$idAnimal = $_POST['id_animal'] ?? '';

$estilosRelatorio = '
<style>
    @page { margin: 34px 38px; }
    body {
        color: #333;
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
    }
    .cabecalho-relatorio {
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid #DDE4C3;
        text-align: center;
    }
    .cabecalho-relatorio h1 {
        margin: 0 0 5px;
        color: #1F4724;
        font-size: 18px;
    }
    .cabecalho-relatorio h2 {
        margin: 0;
        color: #4B5C4D;
        font-size: 14px;
    }
    h2, h3 {
        color: #1F4724;
    }
    h2 { font-size: 15px; }
    h3 { font-size: 13px; }
    .informacao-relatorio {
        margin: 6px 0;
        color: #4B5C4D;
    }
    .resumo-relatorio {
        margin: 14px 0;
        padding: 10px 12px;
        border-left: 4px solid #7BAE37;
        background: #F3F6ED;
    }
    .resumo-relatorio p { margin: 4px 0; }
    table {
        width: 100%;
        margin: 10px 0 18px;
        border-collapse: collapse;
    }
    th, td {
        padding: 7px;
        border: 1px solid #D5E1CA;
        text-align: left;
        vertical-align: top;
    }
    th {
        background: #DDE4C3;
        color: #1F4724;
    }
    .detalhes-relatorio th { width: 28%; }
    .registro-relatorio {
        margin: 14px 0;
        page-break-inside: avoid;
    }
    .rodape-relatorio {
        margin-top: 20px;
        padding-top: 8px;
        border-top: 1px solid #D5E1CA;
        color: #5C6B5D;
        font-size: 9px;
    }
    .vazio-relatorio {
        padding: 14px;
        color: #5C6B5D;
        text-align: center;
    }
</style>';

$iniciarRelatorio = static function ($titulo) use ($estilosRelatorio) {
    $tituloHtml = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');

    return "
        <html>
        <head>
            <meta charset='UTF-8'>
            {$estilosRelatorio}
        </head>
        <body>
            <div class='cabecalho-relatorio'>
                <h1>MUUVI</h1>
                <h2>{$tituloHtml}</h2>
            </div>
    ";
};

$encerrarRelatorio = static function ($html) {
    return $html
        . "<div class='rodape-relatorio'><strong>Emitido em:</strong> "
        . date('d/m/Y H:i')
        . "</div></body></html>";
};

$emitirRelatorio = static function ($html, $nomeArquivo) {
    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream(
        $nomeArquivo,
        ['Attachment' => true]
    );
};

if ($tipoRelatorio == 'leite') {
    
$sql = "
SELECT
    l.tb_data_coleta_leite,
    l.tb_qnt_leite,
    a.tb_nome_animal,
    a.tb_brinco_animal
FROM tb_leite l

INNER JOIN tb_animal a
ON a.tb_id_animal = l.fk_tb_animal_tb_id_animal

WHERE l.tb_data_coleta_leite BETWEEN ? AND ?
";

if (!empty($idAnimal)) {

    $sql .= "
    AND a.tb_id_animal = ?
    ";

}

$sql .= "
ORDER BY l.tb_data_coleta_leite ASC
";

$stmt = mysqli_prepare(
    $conexao,
    $sql
);

if (!empty($idAnimal)) {

    mysqli_stmt_bind_param(
        $stmt,
        "ssi",
        $dataInicio,
        $dataFinal,
        $idAnimal
    );

} else {

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $dataInicio,
        $dataFinal
    );

}

mysqli_stmt_execute($stmt);

$resultado =
    mysqli_stmt_get_result($stmt);

$total = 0;
$quantidadeRegistros = 0;
$maiorProducao = 0;

$html = $iniciarRelatorio('Relatório de Produção de Leite');

$html .= "
    <p class='informacao-relatorio'>
        <strong>Período:</strong>
        " . date('d/m/Y', strtotime($dataInicio)) . " até "
        . date('d/m/Y', strtotime($dataFinal)) . "
    </p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Animal</th>
                <th>Brinco</th>
                <th>Produção (L)</th>
            </tr>
        </thead>
        <tbody>
";

while (
    $linha =
    mysqli_fetch_assoc(
        $resultado
    )
) {

    $quantidadeRegistros++;

    $total +=
        $linha['tb_qnt_leite'];

        if (
    $linha['tb_qnt_leite'] >
    $maiorProducao
) {

    $maiorProducao =
        $linha['tb_qnt_leite'];

}

    $html .= "

    <tr>

        <td>
        "
        .
        date(
            'd/m/Y',
            strtotime(
                $linha['tb_data_coleta_leite']
            )
        )
        .
        "
        </td>

        <td>
        "
        .
        htmlspecialchars(
            $linha['tb_nome_animal'],
            ENT_QUOTES,
            'UTF-8'
        )
        .
        "
        </td>

        <td>
        "
        .
        htmlspecialchars(
            $linha['tb_brinco_animal'],
            ENT_QUOTES,
            'UTF-8'
        )
        .
        "
        </td>

        <td>
        "
        .
        number_format(
            $linha['tb_qnt_leite'],
            2,
            ',',
            '.'
        )
        .
        "
        </td>

    </tr>

    ";
}

$media = 0;

if ($quantidadeRegistros > 0) {

    $media =
        $total /
        $quantidadeRegistros;

}

$html .= "
        </tbody>
    </table>

    <div class='resumo-relatorio'>
        <h3>Resumo da produção</h3>
        <p><strong>Quantidade de registros:</strong> $quantidadeRegistros</p>
        <p><strong>Total produzido:</strong> "
        . number_format($total, 2, ',', '.') . " L</p>
        <p><strong>Média por registro:</strong> "
        . number_format($media, 2, ',', '.') . " L</p>
        <p><strong>Maior produção registrada:</strong> "
        . number_format($maiorProducao, 2, ',', '.') . " L</p>
    </div>
";

$html = $encerrarRelatorio($html);
$emitirRelatorio($html, 'Relatorio_Leite.pdf');

exit;
} elseif ($tipoRelatorio == 'rebanho') {
    $sql = "
    SELECT
        tb_brinco_animal,
        tb_nome_animal,
        tb_categoria_animal,
        tb_raca_animal,
        tb_peso_animal,
        tb_situacao_animal
    FROM tb_animal
    ";

    if (!empty($idAnimal)) {
        $sql .= " WHERE tb_id_animal = ?";
    }

    $sql .= " ORDER BY tb_nome_animal";

    if (!empty($idAnimal)) {
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idAnimal);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
    } else {
        $resultado = mysqli_query($conexao, $sql);
    }

    $totalAnimais = 0;
    $vacas = 0;
    $novilhas = 0;
    $bezerros = 0;

    while (
        $animal =
        mysqli_fetch_assoc(
            $resultado
        )
    ) {

        $totalAnimais++;

        if (
            $animal['tb_categoria_animal']
            == 'Vaca'
        ) {
            $vacas++;
        }

        if (
            $animal['tb_categoria_animal']
            == 'Novilha'
        ) {
            $novilhas++;
        }

        if (
            $animal['tb_categoria_animal']
            == 'Bezerro'
        ) {
            $bezerros++;
        }

    }

    mysqli_data_seek(
        $resultado,
        0
    );

    $html = $iniciarRelatorio('Relatório do Rebanho');
    $html .= "
        <div class='resumo-relatorio'>
            <h3>Resumo do rebanho</h3>
            <p><strong>Total de animais:</strong> $totalAnimais</p>
            <p><strong>Vacas:</strong> $vacas</p>
            <p><strong>Novilhas:</strong> $novilhas</p>
            <p><strong>Bezerros:</strong> $bezerros</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Brinco</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Raça</th>
                    <th>Peso</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
    ";

    while (
        $animal =
        mysqli_fetch_assoc(
            $resultado
        )
    ) {

        $html .= '<tr>';

        foreach ([
            $animal['tb_brinco_animal'],
            $animal['tb_nome_animal'],
            $animal['tb_categoria_animal'],
            $animal['tb_raca_animal'],
            $animal['tb_peso_animal'],
            $animal['tb_situacao_animal']
        ] as $valor) {
            $html .= '<td>' . htmlspecialchars(
                (string) ($valor ?? ''),
                ENT_QUOTES,
                'UTF-8'
            ) . '</td>';
        }

        $html .= '</tr>';

    }

    $html .= "</tbody></table>";
    $html = $encerrarRelatorio($html);
    $emitirRelatorio($html, 'Relatorio_Rebanho.pdf');

    exit;
} elseif ($tipoRelatorio == 'medico') {
    $dataInicioFiltro = !empty($dataInicio) ? $dataInicio : '1000-01-01';
    $dataFinalFiltro = !empty($dataFinal) ? $dataFinal : '9999-12-31';

    $sql = "
        SELECT
            a.tb_nome_animal,
            a.tb_brinco_animal,
            s.tb_tipo_regist_saude,
            s.tb_gravidade_saude,
            s.tb_tratamento_saude,
            s.tb_medicamento_saude,
            s.tb_data_ocorrencia_saude,
            s.tb_quarto_afetado_saude,
            s.tb_alteracao_leite_saude,
            s.tb_sinais_saude,
            s.tb_membro_afetado_saude,
            s.tb_problema_casco_saude,
            s.tb_dificuldade_andar_saude,
            s.tb_local_ferimento_saude,
            s.tb_data_inicio_saude,
            s.tb_data_proxima_saude,
            s.tb_data_fim_saude,
            s.tb_obs_saude,
            s.tb_aplicacao_concluida,
            s.tb_tratamento_concluido
        FROM tb_saude s
        INNER JOIN tb_animal a
            ON a.tb_id_animal = s.fk_tb_animal_tb_id_animal
        WHERE s.tb_data_ocorrencia_saude BETWEEN ? AND ?
    ";

    if (!empty($idAnimal)) {
        $sql .= " AND a.tb_id_animal = ?";
    }

    $sql .= " ORDER BY s.tb_data_ocorrencia_saude DESC, a.tb_nome_animal";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die('Não foi possível preparar o relatório médico.');
    }

    if (!empty($idAnimal)) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $dataInicioFiltro,
            $dataFinalFiltro,
            $idAnimal
        );
    } else {
        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $dataInicioFiltro,
            $dataFinalFiltro
        );
    }

    if (!mysqli_stmt_execute($stmt)) {
        die('Não foi possível consultar os registros de saúde.');
    }

    $resultado = mysqli_stmt_get_result($stmt);

    if (!$resultado) {
        mysqli_stmt_close($stmt);
        die('Não foi possível carregar os registros de saúde.');
    }

    $registros = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $escapar = static function ($valor) {
        return htmlspecialchars(
            (string) ($valor ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );
    };

    $formatarValor = static function ($valor) use ($escapar) {
        if ($valor === null || trim((string) $valor) === '') {
            return '—';
        }

        return nl2br($escapar($valor));
    };

    $formatarData = static function ($data) {
        return !empty($data)
            ? date('d/m/Y', strtotime($data))
            : '—';
    };

    $periodo = 'Todo o período';

    if (!empty($dataInicio) || !empty($dataFinal)) {
        $periodo = (!empty($dataInicio) ? date('d/m/Y', strtotime($dataInicio)) : 'Início')
            . ' até '
            . (!empty($dataFinal) ? date('d/m/Y', strtotime($dataFinal)) : 'hoje');
    }

    $periodoHtml = $escapar($periodo);
    $filtroAnimal = empty($idAnimal) ? 'Todos os animais' : 'Animal selecionado';

    $html = $iniciarRelatorio('Relatório Médico');
    $html .= "
        <p class='informacao-relatorio'><strong>Período:</strong> {$periodoHtml}</p>
        <p class='informacao-relatorio'><strong>Animal:</strong> {$filtroAnimal}</p>
        <div class='resumo-relatorio'>
            <strong>Registros de saúde encontrados:</strong> " . count($registros) . "
        </div>
    ";

    if (empty($registros)) {
        $html .= "<p class='vazio-relatorio'>Nenhum registro de saúde foi encontrado para os filtros selecionados.</p>";
    }

    foreach ($registros as $registro) {
        $campos = [
            ['Data da ocorrência', $formatarData($registro['tb_data_ocorrencia_saude'])],
            ['Tipo de registro', $formatarValor($registro['tb_tipo_regist_saude'])],
            ['Gravidade', $formatarValor($registro['tb_gravidade_saude'])],
            ['Sinais observados', $formatarValor($registro['tb_sinais_saude'])],
            ['Quarto afetado', $formatarValor($registro['tb_quarto_afetado_saude'])],
            ['Alteração no leite', $formatarValor($registro['tb_alteracao_leite_saude'])],
            ['Membro afetado', $formatarValor($registro['tb_membro_afetado_saude'])],
            ['Problema no casco', $formatarValor($registro['tb_problema_casco_saude'])],
            ['Dificuldade para andar', $formatarValor($registro['tb_dificuldade_andar_saude'])],
            ['Local do ferimento', $formatarValor($registro['tb_local_ferimento_saude'])],
            ['Medicamento', $formatarValor($registro['tb_medicamento_saude'])],
            ['Tratamento realizado', $formatarValor($registro['tb_tratamento_saude'])],
            ['Início do tratamento', $formatarData($registro['tb_data_inicio_saude'])],
            ['Próxima aplicação', $formatarData($registro['tb_data_proxima_saude'])],
            ['Término previsto', $formatarData($registro['tb_data_fim_saude'])],
            ['Observações', $formatarValor($registro['tb_obs_saude'])],
        ];

        if (!empty($registro['tb_data_proxima_saude'])) {
            $campos[] = [
                'Status da aplicação',
                (int) $registro['tb_aplicacao_concluida'] === 1 ? 'Concluída' : 'Pendente'
            ];
        }

        if (
            !empty($registro['tb_data_inicio_saude']) ||
            !empty($registro['tb_data_fim_saude'])
        ) {
            $campos[] = [
                'Status do tratamento',
                (int) $registro['tb_tratamento_concluido'] === 1 ? 'Concluído' : 'Pendente'
            ];
        }

        $nomeAnimalHtml = $escapar($registro['tb_nome_animal']);
        $brincoAnimalHtml = $escapar($registro['tb_brinco_animal']);

        $html .= "
            <div class='registro-relatorio'>
                <h3>
                    {$nomeAnimalHtml}
                    — Brinco {$brincoAnimalHtml}
                </h3>
                <table class='detalhes-relatorio'>
        ";

        foreach ($campos as $campo) {
            $rotuloHtml = $escapar($campo[0]);
            $html .= "
                <tr>
                    <th>{$rotuloHtml}</th>
                    <td>{$campo[1]}</td>
                </tr>
            ";
        }

        $html .= "</table></div>";
    }

    $html = $encerrarRelatorio($html);
    $emitirRelatorio($html, 'Relatorio_Medico.pdf');

    exit;
}
else {

    die('Relatório ainda não implementado.');

}
