
<?php
session_start();
include_once('conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$email = $_SESSION['usuario'];

$sql = "SELECT * FROM tb_produtor_rural WHERE tb_email_produtor_rural = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();
$produtor = $resultado->fetch_assoc();
$stmt->close();

if (!$produtor) {
    header("Location: index.php");
    exit;
}

$fotoPerfil = "";

if (!empty($produtor['tb_foto_produtor_rural'])) {
    $fotoPerfil = "data:" . $produtor['tb_tipo_foto_produtor'] . ";base64," .
                  base64_encode($produtor['tb_foto_produtor_rural']);
}

$mensagemPerfil = $_SESSION['mensagem_perfil'] ?? '';
unset($_SESSION['mensagem_perfil']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil - Gado Gestor</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="styleperfil.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <?php include 'menu.php'; ?>

    <main class="pagina-perfil">

        <section class="editar-card">

            <div class="editar-cabecalho">
    <a href="meuperfil.php" class="fechar-edicao" title="Fechar">
×    </a>

    <h1>Editar perfil</h1>
    <p>Atualize as informações da sua conta.</p>
</div>



            <?php if ($mensagemPerfil !== '' && $mensagemPerfil !== 'Perfil atualizado com sucesso!'): ?>
                <div class="mensagem-perfil">
                    <?php echo htmlspecialchars($mensagemPerfil, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form action="perfilFuncoes.php" method="POST" enctype="multipart/form-data">

                <div class="editar-foto-area">

                    <div class="editar-foto-preview">
                        <?php if ($fotoPerfil != ""): ?>
                            <img id="previewFoto" src="<?php echo $fotoPerfil; ?>" alt="Foto de perfil">
                        <?php else: ?>
                            <div class="editar-sem-foto" id="fotoPadrao">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <img id="previewFoto" src="" alt="Prévia da foto" style="display: none;">
                        <?php endif; ?>
                    </div>

                    <div class="editar-foto-texto">
                        <h3>Foto de perfil</h3>
                        <label for="foto">Alterar foto</label>
                        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp">
                        <p>JPG, PNG ou WEBP. Máximo de 5 MB.</p>
                    </div>

                </div>

                <div class="editar-campos">

                    <div class="campo-editar">
                        <label for="nome">Nome</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?php echo htmlspecialchars($produtor['tb_nome_produtor_rural']); ?>"
                            placeholder="Digite seu nome">
                    </div>

                    <div class="campo-editar">
                        <label for="email">E-mail</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($produtor['tb_email_produtor_rural']); ?>"
                            placeholder="Digite seu e-mail">
                    </div>

                    <div class="campo-editar campo-senha">
                        <label for="senha">Nova senha</label>
                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Deixe em branco para manter a senha atual">
                        <small>Preencha somente se quiser alterar sua senha.</small>
                    </div>

                </div>

                <div class="editar-botoes">
                    <a href="meuperfil.php" class="btn-cancelar">Cancelar</a>

                    <button type="submit" name="salvar" class="btn-concluir">
                        <i class="fa-solid fa-check"></i> Concluir
                    </button>
                </div>

            </form>

        </section>

    </main>

    <script>
        <?php if ($mensagemPerfil === 'Perfil atualizado com sucesso!'): ?>
            alert(<?php echo json_encode($mensagemPerfil, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
        <?php endif; ?>

        const campoFoto = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const fotoPadrao = document.getElementById('fotoPadrao');

        campoFoto.addEventListener('change', function () {
            const arquivo = this.files[0];

            if (arquivo) {
                previewFoto.src = URL.createObjectURL(arquivo);
                previewFoto.style.display = 'block';

                if (fotoPadrao) {
                    fotoPadrao.style.display = 'none';
                }
            }
        });
    </script>

</body>
</html>
