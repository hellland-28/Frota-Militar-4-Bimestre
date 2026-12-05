<?php
session_start();

// Quem já está logado não precisa se cadastrar
if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$erros   = [];
$nome    = '';
$login   = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = isset($_POST['nome'])      ? trim($_POST['nome'])  : '';
    $login     = isset($_POST['login'])     ? trim($_POST['login']) : '';
    $senha     = isset($_POST['senha'])     ? $_POST['senha']       : '';
    $confirmar = isset($_POST['confirmar']) ? $_POST['confirmar']   : '';

    if ($nome === '' || $login === '') {
        $erros[] = 'Preencha o nome e o usuário.';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
    }
    if ($senha !== $confirmar) {
        $erros[] = 'As senhas não coincidem.';
    }

    if (empty($erros)) {
        // TODO (dupla): salvar no banco. Algo assim, usando o $pdo do conexao.php:
        //
        // $hash = password_hash($senha, PASSWORD_DEFAULT);
        // $stmt = $pdo->prepare('INSERT INTO usuarios (nome, login, senha) VALUES (?, ?, ?)');
        // $stmt->execute([$nome, $login, $hash]);
        //
        // Se o login já existir (coluna UNIQUE), o execute lança PDOException:
        // capturar com try/catch e adicionar em $erros: 'Este usuário já existe.'

        // TEMPORÁRIO: remover quando o INSERT acima estiver funcionando
        $sucesso = true;
    }
}

require 'includes/funcoes.php';

$titulo = 'Cadastro';
$pagina = 'login';

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="login-caixa">
  <h1>Cadastro</h1>
  <p>Crie seu acesso ao sistema.</p>

  <?php foreach ($erros as $e): ?>
    <div class="erro" role="alert"><?= h($e) ?></div>
  <?php endforeach; ?>

  <?php if ($sucesso): ?>
    <div class="sucesso" role="status">
      Dados válidos. O salvamento no banco será ligado pela dupla.
      <a href="login.php">Ir para o login</a>
    </div>
  <?php else: ?>
    <form method="post" action="cadastro.php">
      <div class="campo">
        <label for="nome">Nome completo</label>
        <input type="text" id="nome" name="nome" required autofocus value="<?= h($nome) ?>">
      </div>

      <div class="campo">
        <label for="login">Usuário</label>
        <input type="text" id="login" name="login" required value="<?= h($login) ?>">
      </div>

      <div class="campo">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required minlength="6">
        <span class="dica">Mínimo de 6 caracteres.</span>
      </div>

      <div class="campo">
        <label for="confirmar">Confirmar senha</label>
        <input type="password" id="confirmar" name="confirmar" required minlength="6">
      </div>

      <button type="submit" class="botao">Cadastrar</button>
    </form>

    <p class="troca">Já tem conta? <a href="login.php">Entrar</a></p>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>