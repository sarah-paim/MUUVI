<?php

include_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idAnimal = $_POST['id_animal'];

    $proprietario = !empty($_POST['proprietario'])
        ? $_POST['proprietario'] : null;

    $lote = !empty($_POST['lote'])
        ? $_POST['lote'] : null;

    $localizacao = !empty($_POST['localizacao'])
        ? $_POST['localizacao'] : null;

    $statusReprodutivo = !empty($_POST['status_reprodutivo'])
        ? $_POST['status_reprodutivo'] : null;

    $dataConcepcao = !empty($_POST['data_concepcao'])
        ? $_POST['data_concepcao'] : null;

    $previsaoParto = !empty($_POST['previsao_parto'])
        ? $_POST['previsao_parto'] : null;

    $reprodutor = !empty($_POST['reprodutor'])
        ? $_POST['reprodutor'] : null;


    $verificar = "SELECT id_animal FROM tb_dados_animal
                  WHERE id_animal = ? LIMIT 1";

    $stmtVerificar = mysqli_prepare($conexao, $verificar);

    mysqli_stmt_bind_param($stmtVerificar, "i", $idAnimal);

    mysqli_stmt_execute($stmtVerificar);

    $resultado = mysqli_stmt_get_result($stmtVerificar);


    if (mysqli_num_rows($resultado) > 0) {

        $sql = "UPDATE tb_dados_animal SET
                proprietario = ?,
                lote = ?,
                localizacao = ?,
                status_reprodutivo = ?,
                data_concepcao = ?,
                previsao_parto = ?,
                reprodutor = ?
                WHERE id_animal = ?";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssi",
            $proprietario,
            $lote,
            $localizacao,
            $statusReprodutivo,
            $dataConcepcao,
            $previsaoParto,
            $reprodutor,
            $idAnimal
        );
    } else {

        $sql = "INSERT INTO tb_dados_animal (
                id_animal,
                proprietario,
                lote,
                localizacao,
                status_reprodutivo,
                data_concepcao,
                previsao_parto,
                reprodutor
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isssssss",
            $idAnimal,
            $proprietario,
            $lote,
            $localizacao,
            $statusReprodutivo,
            $dataConcepcao,
            $previsaoParto,
            $reprodutor
        );
    }

    if (mysqli_stmt_execute($stmt)) {

        header("Location: perfilrebanho.php?id=" . $idAnimal);
        exit;

    } else {

        echo "Erro ao salvar os dados: " . mysqli_error($conexao);

    }
}
?>