<?php
session_start();

// Se já está logado, não precisa ver o login de novo
if (isset($_SESSION['usuario'])) {
    header('Location: veiculos.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = isset($_POST['login']) ? trim($_POST['login']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    // TEMPORÁRIO: usuário fixo para testar. A dupla troca pelo banco.
    if ($login === 'admin' && $senha === '1234') {
        session_regenerate_id(true);
        $_SESSION['usuario'] = 'Administrador';
        header('Location: veiculos.php');
        exit;
    }

    $erro = 'Usuário ou senha incorretos. Confira os dados e tente novamente.';
}

require 'includes/funcoes.php';

$titulo = 'Entrar';
$pagina = 'login';

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="login-caixa">
  <h1>Entrar</h1>
  <p>Acesso restrito a usuários autorizados.</p>

  <?php if ($erro): ?>
    <div class="erro" role="alert"><?= h($erro) ?></div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <div class="campo">
      <label for="login">Usuário</label>
      <input type="text" id="login" name="login" required autofocus
             value="<?= isset($login) ? h($login) : '' ?>">
    </div>

    <div class="campo">
      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" required>
    </div>

    <p class="troca">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    
    <button type="submit" class="botao">Entrar</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>