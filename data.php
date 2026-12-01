<?php

// configuração de data
date_default_timezone_set('America/Sao_Paulo');

$dataAtual = new DateTime();

$meses = array(
        1 => 'janeiro',
        2 => 'fevereiro',
        3 => 'março',
        4 => 'abril',
        5 => 'maio',
        6 => 'junho',
        7 => 'julho',
        8 => 'agosto',
        9 => 'setembro',
        10 => 'outubro',
        11 => 'novembro',
        12 => 'dezembro'
);

$dataFormatada = $dataAtual->format('d') . ' de ' .
    $meses[(int)$dataAtual->format('n')] . ' de ' .
    $dataAtual->format('Y');

$diaSemPort = array(
        'Sunday' => 'Domingo',
        'Monday' => 'Segunda-Feira',
        'Tuesday' => 'Terça-Feira',
        'Wednesday' => 'Quarta-Feira',
        'Thursday' => 'Quinta-Feira',
        'Friday' => 'Sexta-Feira',
        'Saturday' => 'Sábado',
);

$diaSemIng = $dataAtual->format('l');
$diaSem = $diaSemPort[$diaSemIng];
?>
