<?php

include_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idAnimal = $_POST['id_animal'];
    $observacao = trim($_POST['observacao'] ?? '');

    $sql = "UPDATE tb_animal
            SET tb_obs_animal = ?
            WHERE tb_id_animal = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $observacao,
        $idAnimal
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: perfilrebanho.php?id=" . $idAnimal);
        exit;

    } else {

        echo "Erro ao salvar a observação: " . mysqli_error($conexao);

    }
}
?>