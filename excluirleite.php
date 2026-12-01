<?php

include_once('conexao.php');

$idLeite  = $_POST['id_leite'];
$idAnimal = $_POST['id_animal'];

$sql = "
DELETE FROM tb_leite
WHERE tb_id_leite = ?
";

$stmt = mysqli_prepare(
    $conexao,
    $sql
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $idLeite
);

if (mysqli_stmt_execute($stmt))
{
    echo "
    <script>
        alert('Registro excluído com sucesso!');
        window.location.href='perfilrebanho.php?id=$idAnimal';
    </script>
    ";
}
else
{
    echo "
    <script>
        alert('Erro ao excluir o registro.');
        window.history.back();
    </script>
    ";
}
