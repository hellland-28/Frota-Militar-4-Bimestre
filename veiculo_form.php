<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

// Se vier ?id= na URL, é edição: busca o veículo no banco.
$v = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM veiculos WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $v = $stmt->fetch() ?: null;
}
$editando = ($v !== null);

// Erro e dados digitados, deixados por veiculo_salvar.php quando a validação falha
$erro   = isset($_SESSION['erro'])   ? $_SESSION['erro']   : '';
$antigo = isset($_SESSION['antigo']) ? $_SESSION['antigo'] : null;
unset($_SESSION['erro'], $_SESSION['antigo']);

// Valores que aparecem nos campos (vazios no cadastro)
$dados = $antigo ? $antigo : ($editando ? $v : [
    'placa' => '', 'tipo' => '', 'modelo' => '',
    'ano' => '', 'unidade' => '', 'status' => 'Ativo',
]);

$titulo = $editando ? 'Editar veículo' : 'Cadastrar veículo';
$pagina = 'gestao';

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="cabecalho-pagina">
  <div>
    <h1><?= h($titulo) ?></h1>
    <?php if ($editando): ?>
      <p>Placa <?= h($dados['placa']) ?></p>
    <?php endif; ?>
  </div>
</div>

<?php if ($erro): ?>
  <div class="erro" role="alert"><?= h($erro) ?></div>
<?php endif; ?>

<form class="form-veiculo" method="post" action="veiculo_salvar.php">
  <input type="hidden" name="id" value="<?= $editando ? (int)$v['id'] : '' ?>">

  <div class="grade-form">
    <div class="campo">
      <label for="placa">Placa</label>
      <input type="text" id="placa" name="placa" required maxlength="10"
             value="<?= h($dados['placa']) ?>">
      <span class="dica">Exemplo: EB 10-482</span>
    </div>

    <div class="campo">
      <label for="tipo">Tipo</label>
      <select id="tipo" name="tipo" required>
        <option value="">Selecione</option>
        <?php foreach ($tipos as $t): ?>
          <option<?= $t === $dados['tipo'] ? ' selected' : '' ?>><?= h($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="campo">
      <label for="modelo">Modelo</label>
      <input type="text" id="modelo" name="modelo" required
             value="<?= h($dados['modelo']) ?>">
    </div>

    <div class="campo">
      <label for="ano">Ano de fabricação</label>
      <input type="number" id="ano" name="ano" min="1950" max="2100"
             value="<?= h($dados['ano']) ?>">
    </div>

    <div class="campo">
      <label for="unidade">Unidade</label>
      <select id="unidade" name="unidade" required>
        <option value="">Selecione</option>
        <?php foreach ($unidades as $u): ?>
          <option<?= $u === $dados['unidade'] ? ' selected' : '' ?>><?= h($u) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="campo">
      <label for="status">Situação</label>
      <select id="status" name="status" required>
        <?php foreach ($statusLista as $s): ?>
          <option<?= $s === $dados['status'] ? ' selected' : '' ?>><?= h($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-acoes">
    <button type="submit" class="botao">Salvar veículo</button>
    <a class="botao sec" href="veiculos.php">Cancelar</a>
  </div>
</form>

<?php include 'includes/footer.php'; ?>