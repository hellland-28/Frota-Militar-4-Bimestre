<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/dados_exemplo.php';

$titulo = 'Relatórios';
$pagina = 'relatorio';


// ===== Relatório 1: veículos com filtros =====
$fStatus  = isset($_GET['status'])  ? $_GET['status']  : '';
$fTipo    = isset($_GET['tipo'])    ? $_GET['tipo']    : '';
$fUnidade = isset($_GET['unidade']) ? $_GET['unidade'] : '';

$filtrados = array_filter($veiculos, function ($v) use ($fStatus, $fTipo, $fUnidade) {
    return ($fStatus === ''  || $v['status']  === $fStatus)
        && ($fTipo === ''    || $v['tipo']    === $fTipo)
        && ($fUnidade === '' || $v['unidade'] === $fUnidade);
});


// ===== Relatório 2: gasto de manutenção por veículo =====
$gastos = [];
foreach ($manutencoes as $m) {
    $id = $m['veiculo_id'];

    if (!isset($gastos[$id])) {
        $gastos[$id] = ['qtd' => 0, 'total' => 0, 'ultima' => ''];
    }

    $gastos[$id]['qtd']++;
    $gastos[$id]['total'] += $m['custo'];

    if ($m['data'] > $gastos[$id]['ultima']) {
        $gastos[$id]['ultima'] = $m['data'];
    }
}


// Do maior gasto para o menor (uasort mantém o id do veículo como chave)
uasort($gastos, function ($a, $b) {
    return $b['total'] <=> $a['total'];
});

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
              <span class="barra" style="width: <?= round($g['total'] * 100 / $maior) ?>%"></span>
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