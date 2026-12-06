<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

$titulo = 'Manutenção';
$pagina = 'manutencao';

$veiculos = $pdo->query('SELECT * FROM veiculos ORDER BY placa')->fetchAll();

// Filtro por veículo (0 = todos)
$fVeiculo = isset($_GET['veiculo']) ? (int)$_GET['veiculo'] : 0;

// Mais recentes primeiro (datas no formato AAAA-MM-DD ordenam como texto)
if ($fVeiculo > 0) {
    $stmt = $pdo->prepare('SELECT * FROM manutencoes WHERE veiculo_id = ? ORDER BY data DESC, id DESC');
    $stmt->execute([$fVeiculo]);
} else {
    $stmt = $pdo->prepare('SELECT * FROM manutencoes ORDER BY data DESC, id DESC');
    $stmt->execute();
}
$filtradas = $stmt->fetchAll();

$total = array_sum(array_column($filtradas, 'custo'));

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="cabecalho-pagina">
  <div>
    <h1>Manutenção</h1>
    <p><?= count($filtradas) ?> serviço(s) &middot; total <?= moeda($total) ?></p>
  </div>
  <a class="botao" href="manutencao_form.php">Registrar manutenção</a>
</div>

<form class="filtros" method="get" action="manutencoes.php">
  <div class="campo">
    <label for="veiculo">Veículo</label>
    <select id="veiculo" name="veiculo">
      <option value="0">Todos</option>
      <?php foreach ($veiculos as $v): ?>
        <option value="<?= (int)$v['id'] ?>"<?= (int)$v['id'] === $fVeiculo ? ' selected' : '' ?>>
          <?= h($v['placa'] . ' - ' . $v['modelo']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="botao">Filtrar</button>
  <a class="botao sec" href="manutencoes.php">Limpar</a>
</form>

<?php if ($filtradas): ?>
<div class="tabela-rolagem">
  <table>
    <thead>
      <tr>
        <th>Data</th>
        <th>Veículo</th>
        <th>Serviço</th>
        <th class="num">Custo</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($filtradas as $m): ?>
        <?php $veic = buscarVeiculo($veiculos, $m['veiculo_id']); ?>
        <tr>
          <td><?= dataBR($m['data']) ?></td>
          <td><?= $veic ? h($veic['placa'] . ' - ' . $veic['modelo']) : 'Veículo removido' ?></td>
          <td><?= h($m['descricao']) ?></td>
          <td class="num"><?= moeda($m['custo']) ?></td>
          <td class="acoes">
            <a class="botao sec pequeno" href="manutencao_form.php?id=<?= (int)$m['id'] ?>">Editar</a>
            <a class="botao perigo pequeno" href="manutencao_excluir.php?id=<?= (int)$m['id'] ?>"
               onclick="return confirm('Excluir este registro de manutenção?');">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <p class="vazio">Nenhuma manutenção encontrada. Ajuste o filtro ou clique em Limpar.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>