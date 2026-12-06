<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

$titulo = 'Relatórios';
$pagina = 'relatorio';

// Todos os veículos (para o contador "X de Y")
$veiculos = $pdo->query('SELECT * FROM veiculos ORDER BY placa')->fetchAll();


// ===== Relatório 1: veículos com filtros =====
$fStatus  = isset($_GET['status'])  ? $_GET['status']  : '';
$fTipo    = isset($_GET['tipo'])    ? $_GET['tipo']    : '';
$fUnidade = isset($_GET['unidade']) ? $_GET['unidade'] : '';

$sql    = 'SELECT * FROM veiculos WHERE 1 = 1';
$params = [];

if ($fStatus !== '') {
    $sql     .= ' AND status = ?';
    $params[] = $fStatus;
}
if ($fTipo !== '') {
    $sql     .= ' AND tipo = ?';
    $params[] = $fTipo;
}
if ($fUnidade !== '') {
    $sql     .= ' AND unidade = ?';
    $params[] = $fUnidade;
}
$sql .= ' ORDER BY placa';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$filtrados = $stmt->fetchAll();


// ===== Relatório 2: gasto de manutenção por veículo =====
// O banco já agrupa e ordena do maior gasto para o menor.
$linhas = $pdo->query('SELECT veiculo_id, COUNT(id) AS qtd, SUM(custo) AS total, MAX(data) AS ultima
                       FROM manutencoes
                       GROUP BY veiculo_id
                       ORDER BY total DESC')->fetchAll();

// Monta no formato que o HTML espera: [id_do_veiculo => ['qtd', 'total', 'ultima']]
$gastos = [];
foreach ($linhas as $l) {
    $gastos[(int)$l['veiculo_id']] = [
        'qtd'    => (int)$l['qtd'],
        'total'  => (float)$l['total'],
        'ultima' => $l['ultima'],
    ];
}

$totalGeral = array_sum(array_column($gastos, 'total'));
$maior      = $gastos ? max(array_column($gastos, 'total')) : 0;

include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="cabecalho-pagina">
  <div>
    <h1>Relatórios</h1>
    <p>Consulte a frota e os custos de manutenção.</p>
  </div>
  <button type="button" class="botao sec" onclick="window.print()">Imprimir</button>
</div>


<!-- ===== Relatório 1 ===== -->
<section class="relatorio">
  <h2>Veículos da frota</h2>

  <form class="filtros" method="get" action="relatorios.php">
    <div class="campo">
      <label for="status">Situação</label>
      <select id="status" name="status">
        <option value="">Todas</option>
        <?php foreach ($statusLista as $s): ?>
          <option<?= $s === $fStatus ? ' selected' : '' ?>><?= h($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="campo">
      <label for="tipo">Tipo</label>
      <select id="tipo" name="tipo">
        <option value="">Todos</option>
        <?php foreach ($tipos as $t): ?>
          <option<?= $t === $fTipo ? ' selected' : '' ?>><?= h($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="campo">
      <label for="unidade">Unidade</label>
      <select id="unidade" name="unidade">
        <option value="">Todas</option>
        <?php foreach ($unidades as $u): ?>
          <option<?= $u === $fUnidade ? ' selected' : '' ?>><?= h($u) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" class="botao">Filtrar</button>
    <a class="botao sec" href="relatorios.php">Limpar</a>
  </form>

  <p class="resumo-relatorio"><strong><?= count($filtrados) ?></strong> de <?= count($veiculos) ?> veículos</p>

  <?php if ($filtrados): ?>
  <div class="tabela-rolagem">
    <table>
      <thead>
        <tr>
          <th>Placa</th>
          <th>Tipo</th>
          <th>Modelo</th>
          <th>Ano</th>
          <th>Unidade</th>
          <th>Situação</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($filtrados as $v): ?>
        <tr>
          <td><?= h($v['placa']) ?></td>
          <td><?= h($v['tipo']) ?></td>
          <td><?= h($v['modelo']) ?></td>
          <td><?= h($v['ano']) ?></td>
          <td><?= h($v['unidade']) ?></td>
          <td><span class="selo <?= classeStatus($v['status']) ?>"><?= h($v['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
    <p class="vazio">Nenhum veículo corresponde a esses filtros. Ajuste a seleção ou clique em Limpar.</p>
  <?php endif; ?>
</section>


<!-- ===== Relatório 2 ===== -->
<section class="relatorio">
  <h2>Gasto com manutenção por veículo</h2>

  <?php if ($gastos): ?>
  <div class="tabela-rolagem">
    <table>
      <thead>
        <tr>
          <th>Veículo</th>
          <th class="num">Serviços</th>
          <th>Último serviço</th>
          <th class="num">Total gasto</th>
          <th>Proporção</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($gastos as $idVeiculo => $g): ?>
          <?php $veic = buscarVeiculo($veiculos, $idVeiculo); ?>
          <tr>
            <td><?= $veic ? h($veic['placa'] . ' - ' . $veic['modelo']) : 'Veículo removido' ?></td>
            <td class="num"><?= (int)$g['qtd'] ?></td>
            <td><?= dataBR($g['ultima']) ?></td>
            <td class="num"><?= moeda($g['total']) ?></td>
            <td class="col-barra">
              <span class="barra" style="width: <?= $maior > 0 ? round($g['total'] * 100 / $maior) : 0 ?>%"></span>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td>Total geral</td>
          <td class="num"><?= array_sum(array_column($gastos, 'qtd')) ?></td>
          <td></td>
          <td class="num"><?= moeda($totalGeral) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
  <?php else: ?>
    <p class="vazio">Ainda não há manutenções registradas.</p>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>