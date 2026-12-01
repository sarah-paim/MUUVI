<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include_once('conexao.php');

$perfilMenu = null;

if (isset($_SESSION['usuario'])) {
  $emailPerfilMenu = $_SESSION['usuario'];
  $sqlPerfilMenu = "
    SELECT
      p.tb_nome_produtor_rural,
      p.tb_email_produtor_rural,
      p.tb_foto_produtor_rural,
      p.tb_tipo_foto_produtor
    FROM tb_produtor_rural p
    WHERE p.tb_email_produtor_rural = ?
  ";
  $stmtPerfilMenu = $conexao->prepare($sqlPerfilMenu);
  $stmtPerfilMenu->bind_param("s", $emailPerfilMenu);
  $stmtPerfilMenu->execute();
  $resultadoPerfilMenu = $stmtPerfilMenu->get_result();
  $perfilMenu = $resultadoPerfilMenu->fetch_assoc();
  $stmtPerfilMenu->close();
}

$fotoPerfilMenu = '';
if ($perfilMenu && !empty($perfilMenu['tb_foto_produtor_rural'])) {
  $fotoPerfilMenu = 'data:' . $perfilMenu['tb_tipo_foto_produtor'] . ';base64,' .
    base64_encode($perfilMenu['tb_foto_produtor_rural']);
}
?>
<link rel="stylesheet" href="stylemenu.css">
<div class="card">
  <div class="menu">
    <div class="toggle">
      <div class="line-1"></div>
      <div class="line-2"></div>
    </div>
 
    <ul>
      <span>
        <div class="logo">
          <img src="img/logo.png" alt="" width="60" height="60">
        </div>
      </span>
 
      <br><br>
 
      <li>
        <a href="home.php">
          <i class="fas">
            <img src="img/home.png" alt="" width="30" height="30">
          </i>
          <span>Início</span>
        </a>
      </li>
 
      <li>
        <a href="rebanho.php">
          <i class="fas">
            <img src="img/rebanho.png" alt="" width="30" height="30">
          </i>
          <span>Rebanho</span>
        </a>
      </li>
 
      <li>
        <a href="atividade.php">
          <i class="fas">
            <img src="img/atividade.png" alt="" width="30" height="30">
          </i>
          <span>Atividades</span>
        </a>
      </li>
 
     <div class="menu-spacer"></div>
 
      <li>
        <a href="home.php?perfil=1" id="open-profile-modal">
          <i class="fas">
            <img src="img/pessoa.png" alt="" width="32" height="32">
          </i>
          <span>Meu Perfil</span>
        </a>
      </li>
 
      <!-- sair -->
       <li>
  <a href="index.php" id="logout-link">
    <i class="fas">
      <img src="img/sairr.png" alt="" width="58" height="56">
    </i>
    <span>Sair</span>
  </a>
</li>
 
     </ul>
</div>
</div>
<?php if ($perfilMenu): ?>
<div id="profile-modal" class="modal-perfil" aria-hidden="true">
  <section class="modal-perfil-painel" role="dialog" aria-modal="true" aria-labelledby="perfil-modal-nome">
    <div class="perfil-modal-capa">
      <button type="button" class="perfil-modal-fechar" id="close-profile-modal" aria-label="Fechar perfil">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="perfil-modal-avatar">
      <?php if ($fotoPerfilMenu !== ''): ?>
        <img src="<?php echo $fotoPerfilMenu; ?>" alt="Foto de perfil">
      <?php else: ?>
        <i class="fa-solid fa-user" aria-hidden="true"></i>
      <?php endif; ?>
    </div>

    <div class="perfil-modal-conteudo">
      <h2 id="perfil-modal-nome"><?php echo htmlspecialchars($perfilMenu['tb_nome_produtor_rural'], ENT_QUOTES, 'UTF-8'); ?></h2>
      <p class="perfil-modal-email"><?php echo htmlspecialchars($perfilMenu['tb_email_produtor_rural'], ENT_QUOTES, 'UTF-8'); ?></p>

      <div class="perfil-modal-acoes">
        <a href="editar_perfil.php" class="perfil-modal-editar">
          Editar perfil
        </a>
      </div>
    </div>
  </section>
</div>
<?php endif; ?>
<!-- Modal de confirmação (fora do menu) -->
<div id="logout-modal" class="modal">
 
  <div class="modal-content">
 
    <p>Tem certeza que deseja sair?</p>
 
    <div class="modal-buttons">
      <button id="confirm-logout">Sim</button>
      <button id="cancel-logout">Cancelar</button>
    </div>
 
  </div>
 
</div>

 
<script>
 
let menu = document.querySelector('.menu');
let toggle = document.querySelector('.toggle');
let logoutLink = document.getElementById('logout-link');
let modal = document.getElementById('logout-modal');
let confirmBtn = document.getElementById('confirm-logout');
let cancelBtn = document.getElementById('cancel-logout');
let profileLink = document.getElementById('open-profile-modal');
let profileModal = document.getElementById('profile-modal');
let closeProfileModal = document.getElementById('close-profile-modal');

function abrirPerfil() {
  if (!profileModal) return;
  profileModal.classList.add('aberto');
  profileModal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('modal-perfil-aberto');
  if (closeProfileModal) closeProfileModal.focus();
}

function fecharPerfil() {
  if (!profileModal) return;
  profileModal.classList.remove('aberto');
  profileModal.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('modal-perfil-aberto');
  if (profileLink) profileLink.focus();

  if (window.location.search.indexOf('perfil=1') !== -1) {
    window.history.replaceState({}, '', window.location.pathname + window.location.hash);
  }
}
 
toggle.addEventListener('click', () => {
  menu.classList.toggle('active');
});
 
logoutLink.addEventListener('click', (event) => {
  event.preventDefault();
  modal.style.display = 'block'; // só aparece aqui
});
 
confirmBtn.addEventListener('click', () => {
  window.location.href = logoutLink.getAttribute('href');
});
 
cancelBtn.addEventListener('click', () => {
  modal.style.display = 'none';
});
 
window.addEventListener('click', (event) => {
  if (event.target === modal) {
    modal.style.display = 'none';
  }
});

if (profileLink && profileModal) {
  profileLink.addEventListener('click', (event) => {
    event.preventDefault();
    abrirPerfil();
  });

  profileModal.addEventListener('click', (event) => {
    if (event.target === profileModal) fecharPerfil();
  });

  if (closeProfileModal) closeProfileModal.addEventListener('click', fecharPerfil);

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && profileModal.classList.contains('aberto')) {
      fecharPerfil();
    }
  });

  if (new URLSearchParams(window.location.search).get('perfil') === '1') {
    abrirPerfil();
  }
}
 
</script>