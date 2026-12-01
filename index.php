<?php
include_once('conexao.php');
session_start();

// cadastro
if (isset($_POST['cadastro'])) {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Verifica se já existe esse email
    $check = "SELECT * FROM tb_produtor_rural WHERE tb_email_produtor_rural='$email'";
    $res = $conexao->query($check);

    if ($res->num_rows > 0) {
        echo "<script>alert('Este e-mail já está cadastrado!');</script>";
    } else {
        $sql = "INSERT INTO tb_produtor_rural (tb_nome_produtor_rural, tb_email_produtor_rural, tb_senha_produtor_rural)
                VALUES ('$nome','$email','$senha')";
        if ($conexao->query($sql)) {
            echo "<script>alert('Cadastro realizado com sucesso! Agora faça login.');</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar: ".$conexao->error."');</script>";
        }
    }
}

// login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM tb_produtor_rural 
            WHERE tb_email_produtor_rural='$email' AND tb_senha_produtor_rural='$senha'";
    $result = $conexao->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['usuario'] = $email;
        header("Location: home.php");
        exit;
    } else {
        echo "<script>alert('Usuário ou senha inválidos!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gado Gestor</title>
    <link rel="stylesheet" href="stylelogin.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
<div class="container" id="container">

    <!-- cadastro -->
    <div class="form-container sign-up-container">
        <form action="" method="POST">
            <h1>Criar conta</h1>
            <span>Preencha os dados para se cadastrar</span>
            <br>
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <br>
            <button type="submit" name="cadastro">Cadastrar</button>
        </form>
    </div>

    <!-- login -->
    <div class="form-container sign-in-container">
        <form action="" method="POST">
            <img src="img/logo.png" alt="" width="100" height="100">
            <br>
            <h1>Entrar</h1>
            <span>Use sua conta para acessar</span>
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit" name="login">Entrar</button>
        </form>
    </div>

    <!-- área de troca entre login e cadastro -->
    <div class="overlay-container">
        <div class="overlay">
            <!-- painel esquerdo -->
            <div class="overlay-panel overlay-left">
                <h1>Bem-vindo de volta!</h1>
                <p>Entre com seus dados para acessar o Gado Gestor.</p>
                <button class="ghost" id="signIn">Entrar</button>
            </div>
            <!-- painel direito -->
            <div class="overlay-panel overlay-right">
                <img src="img/profile.png" alt="" width="105" height="100">
                <br>
                <h1>Olá!</h1>
                <p>Cadastre-se para começar a utilizar o Gado Gestor.</p>
                <button class="ghost" id="signUp">Criar conta</button>
            </div>
        </div>
    </div>
</div>

<script>
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const container = document.getElementById('container');

    signUpButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
    });

    signInButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
    });
</script>
</body>
</html>
