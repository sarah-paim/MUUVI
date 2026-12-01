<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_animal'])) {
    
    $id = (int)$_POST['id_animal'];

    if (excluirAnimal($id)) {
        header("Location: rebanho.php");
        exit();
    } else {
        echo "Erro ao excluir o animal.";
    }
}
?>