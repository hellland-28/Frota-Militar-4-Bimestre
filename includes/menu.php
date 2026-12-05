<?php
$pagina = isset($pagina) ? $pagina : '';

function ativo($nome, $pagina) {
    return $nome === $pagina ? 'ativo' : '';
}
?>

<header class="topo-site">
  <a class="logo" href="index.php">SGFM</a>
  <nav aria-label="Menu principal">
    <?php if (isset($_SESSION['usuario'])): ?>
      <a href="logout.php">Sair</a>
    <?php else: ?>
      <a class="<?= ativo('login', $pagina) ?>" href="login.php">Entrar</a>
    <?php endif; ?>
    <a class="<?= ativo('inicio', $pagina) ?>" href="index.php">Início</a>
    <a class="<?= ativo('manutencao', $pagina) ?>" href="manutencoes.php">Manutenção</a>
    <a class="<?= ativo('relatorio', $pagina) ?>" href="relatorios.php">Relatório</a>
    <a class="<?= ativo('gestao', $pagina) ?>" href="veiculos.php">Gestão</a>
  </nav>
</header>
<main class="conteudo">