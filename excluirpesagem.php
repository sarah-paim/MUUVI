<?php

include_once("conexao.php");

$idPesagem = (int) $_POST['id_pesagem'];
$idAnimal = (int) $_POST['id_animal'];

$sql = "DELETE FROM tb_historico_peso
        WHERE id_pesagem = ? AND id_animal = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $idPesagem,
    $idAnimal
);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: perfilrebanho.php?id=" . $idAnimal);
exit;

?>