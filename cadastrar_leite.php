<?php

include_once('conexao.php');

$id_animal   = $_POST['id_animal'];
$qnt_leite   = $_POST['qnt_leite'];
$data_coleta = $_POST['data_coleta'];
$obs_leite   = $_POST['obs_leite'];

$sql = "
INSERT INTO tb_leite
(
    tb_qnt_leite,
    tb_data_coleta_leite,
    tb_obs_leite,
    fk_tb_animal_tb_id_animal
)
VALUES
(
    ?,
    ?,
    ?,
    ?
)
";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "dssi",
    $qnt_leite,
    $data_coleta,
    $obs_leite,
    $id_animal
);

if (mysqli_stmt_execute($stmt))
{
    echo "
    <script>
        alert('Produção de leite registrada com sucesso!');
        window.location.href='perfilrebanho.php?id=$id_animal';
    </script>
    ";
}
else
{
    echo "
    <script>
        alert('Erro ao registrar a produção de leite.');
        window.history.back();
    </script>
    ";
}

exit;