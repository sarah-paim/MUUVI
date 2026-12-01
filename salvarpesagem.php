<?php
include_once("conexao.php");
include_once("funcoes.php");

$idAnimal = $_POST['id_animal'];
$peso = $_POST['peso'];
$dataPesagem = $_POST['data_pesagem'];

if (salvarPesagem($conexao, $idAnimal, $peso, $dataPesagem)) {
    header("Location: perfilrebanho.php?id=" . $idAnimal);
    exit;
}

echo "Erro ao salvar pesagem.";
?>