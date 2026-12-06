<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

$veiculos = $pdo->query('SELECT * FROM veiculos ORDER BY placa')->fetchAll();

// Com ?id= é edição: busca a manutenção no banco
$m = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM manutencoes WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $m = $stmt->fetch() ?: null;
}
$editando = ($m !== null);

// Erro e dados digitados, deixados por manutencao_salvar.php quando a validação falha
$erro   = isset($_SESSION['erro'])   ? $_SESSION['erro']   : '';
$antigo = isset($_SESSION['antigo']) ? $_SESSION['antigo'] : null;
unset($_SESSION['erro'], $_SESSION['antigo']);

$dados = $antigo ? $antigo : ($editando ? $m : [
    'veiculo_id' => 0,
    'data'       => date('Y-m-d'),   // hoje
    'descricao'  => '',
    'custo'      => '',
]);

$titulo = $editando ? 'Editar manutenção' : 'Registrar manutenção';
$pagina = 'manutencao';

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="cabecalho-pagina">
  <div>
    <h1><?= h($titulo) ?></h1>
  </div>
</div>

<?php if ($erro): ?>
  <div class="erro" role="alert"><?= h($erro) ?></div>
<?php endif; ?>

<form class="form-veiculo" method="post" action="manutencao_salvar.php">
  <input type="hidden" name="id" value="<?= $editando ? (int)$m['id'] : '' ?>">

  <div class="grade-form">
    <div class="campo campo-largo">
      <label for="veiculo_id">Veículo</label>
      <select id="veiculo_id" name="veiculo_id" required>
        <option value="">Selecione</option>
        <?php foreach ($veiculos as $v): ?>
          <option value="<?= (int)$v['id'] ?>"<?= (int)$v['id'] === (int)$dados['veiculo_id'] ? ' selected' : '' ?>>
            <?= h($v['placa'] . ' - ' . $v['modelo']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="campo">
      <label for="data">Data do serviço</label>
      <input type="date" id="data" name="data" required value="<?= h($dados['data']) ?>">
    </div>

    <div class="campo">
      <label for="custo">Custo (R$)</label>
      <input type="number" id="custo" name="custo" min="0" step="0.01"
             value="<?= h($dados['custo']) ?>">
    </div>

    <div class="campo campo-largo">
      <label for="descricao">Descrição do serviço</label>
      <textarea id="descricao" name="descricao" rows="4" required><?= h($dados['descricao']) ?></textarea>
    </div>
  </div>

  <div class="form-acoes">
    <button type="submit" class="botao">Salvar manutenção</button>
    <a class="botao sec" href="manutencoes.php">Cancelar</a>
  </div>
</form>

<?php include 'includes/footer.php'; ?>