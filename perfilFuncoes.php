<?php
session_start();
include_once('conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['salvar'])) {

    $emailAtual = $_SESSION['usuario'];

    // busca o produtor
    $sql = "SELECT tb_id_produtor_rural FROM tb_produtor_rural
            WHERE tb_email_produtor_rural = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $emailAtual);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $produtor = $resultado->fetch_assoc();
    $stmt->close();

    if (!$produtor) {
        $_SESSION['mensagem_perfil'] = "Não foi possível localizar sua conta.";
        header("Location: editar_perfil.php");
        exit;
    }

    $idProdutor = $produtor['tb_id_produtor_rural'];

    $nome = trim($_POST['nome'] ?? '');
    $novoEmail = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    // verifica se o e-mail já está em uso
    if ($novoEmail != "" && $novoEmail != $emailAtual) {

        $sql = "SELECT tb_id_produtor_rural FROM tb_produtor_rural
                WHERE tb_email_produtor_rural = ?
                AND tb_id_produtor_rural != ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("si", $novoEmail, $idProdutor);
        $stmt->execute();

        $resultadoEmail = $stmt->get_result();
        $emailExiste = $resultadoEmail->num_rows > 0;

        $stmt->close();

        if ($emailExiste) {
            $_SESSION['mensagem_perfil'] = "Esse e-mail já está sendo utilizado por outra conta.";
            header("Location: editar_perfil.php");
            exit;
        }
    }

    // valida a foto antes de salvar
    $foto = null;
    $tipoFoto = null;
    $enviarFoto = false;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {

        if ($_FILES['foto']['error'] != 0) {
            $_SESSION['mensagem_perfil'] = "Ocorreu um erro ao enviar a foto.";
            header("Location: editar_perfil.php");
            exit;
        }

        $arquivoTemporario = $_FILES['foto']['tmp_name'];
        $tamanhoFoto = $_FILES['foto']['size'];
        $informacoesFoto = getimagesize($arquivoTemporario);

        if ($tamanhoFoto > 5 * 1024 * 1024 || $informacoesFoto === false) {
            $_SESSION['mensagem_perfil'] = "A imagem deve ser válida e ter até 5 MB.";
            header("Location: editar_perfil.php");
            exit;
        }

        $tipoFoto = $informacoesFoto['mime'];

        if (!in_array($tipoFoto, ['image/jpeg', 'image/png', 'image/webp'])) {
            $_SESSION['mensagem_perfil'] = "Formato inválido. Use JPG, PNG ou WEBP.";
            header("Location: editar_perfil.php");
            exit;
        }

        $foto = file_get_contents($arquivoTemporario);
        $enviarFoto = true;
    }

    $alterou = false;

    // atualiza o nome
    if ($nome != "") {
        $sql = "UPDATE tb_produtor_rural
                SET tb_nome_produtor_rural = ?
                WHERE tb_id_produtor_rural = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("si", $nome, $idProdutor);
        $stmt->execute();
        $stmt->close();

        $alterou = true;
    }

    // atualiza o e-mail
    if ($novoEmail != "" && $novoEmail != $emailAtual) {
        $sql = "UPDATE tb_produtor_rural
                SET tb_email_produtor_rural = ?
                WHERE tb_id_produtor_rural = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("si", $novoEmail, $idProdutor);
        $stmt->execute();
        $stmt->close();

        $_SESSION['usuario'] = $novoEmail;
        $alterou = true;
    }

    // atualiza a senha
    if ($senha != "") {
        $sql = "UPDATE tb_produtor_rural
                SET tb_senha_produtor_rural = ?
                WHERE tb_id_produtor_rural = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("si", $senha, $idProdutor);
        $stmt->execute();
        $stmt->close();

        $alterou = true;
    }

    // atualiza a foto
    if ($enviarFoto) {
        $sql = "UPDATE tb_produtor_rural
                SET tb_foto_produtor_rural = ?,
                    tb_tipo_foto_produtor = ?
                WHERE tb_id_produtor_rural = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("bsi", $foto, $tipoFoto, $idProdutor);
        $stmt->send_long_data(0, $foto);
        $stmt->execute();
        $stmt->close();

        $alterou = true;
    }

    if ($alterou) {
        $_SESSION['mensagem_perfil'] = "Perfil atualizado com sucesso!";
    } else {
        $_SESSION['mensagem_perfil'] = "Nenhuma alteração foi feita.";
    }

    header("Location: editar_perfil.php");
    exit;
}

header("Location: meuperfil.php");
exit;
?>