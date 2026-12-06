<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

$titulo = 'Início';
$pagina = 'inicio';


// ===== Dados do banco =====
$veiculos    = $pdo->query('SELECT * FROM veiculos ORDER BY placa')->fetchAll();
$manutencoes = $pdo->query('SELECT * FROM manutencoes ORDER BY data DESC, id DESC')->fetchAll();


// ===== Indicadores =====
$total    = count($veiculos);
$contagem = array_count_values(array_column($veiculos, 'status'));

$ativos   = isset($contagem['Ativo'])         ? $contagem['Ativo']         : 0;
$emManut  = isset($contagem['Em manutenção']) ? $contagem['Em manutenção'] : 0;
$baixados = isset($contagem['Baixado'])       ? $contagem['Baixado']       : 0;


// Porcentagem de cada situação (evita dividir por zero se a frota estiver vazia)
$pct = function ($n) use ($total) {
    return $total > 0 ? round($n * 100 / $total, 1) : 0;
};


// ===== Veículos que estão em manutenção agora =====
$paradosAgora = array_filter($veiculos, function ($v) {
    return $v['status'] === 'Em manutenção';
});


// ===== 4 manutenções mais recentes =====
$recentes = $manutencoes;
usort($recentes, function ($a, $b) {
    return strcmp($b['data'], $a['data']);
});
$recentes = array_slice($recentes, 0, 4);

$gastoTotal = array_sum(array_column($manutencoes, 'custo'));

include 'includes/header.php';
include 'includes/menu.php';
?>



<div class="cabecalho-pagina">
  <div>
    <h1>Início</h1>
    <p>Olá, <?= h($_SESSION['usuario']) ?>. Este é o resumo da frota.</p>
  </div>
  <a class="botao" href="veiculo_form.php">Cadastrar veículo</a>
</div>

<!-- ===== Indicadores ===== -->
<section aria-label="Resumo da frota">
  <div class="indicadores">
    <div class="indicador">
      <span class="valor"><?= $total ?></span>
      <span class="rotulo">Veículos na frota</span>
    </div>
    <div class="indicador">
      <span class="valor"><?= $ativos ?></span>
      <span class="rotulo selo ativo">Ativos</span>
    </div>
    <div class="indicador">
      <span class="valor"><?= $emManut ?></span>
      <span class="rotulo selo manut">Em manutenção</span>
    </div>
    <div class="indicador">
      <span class="valor"><?= $baixados ?></span>
      <span class="rotulo selo baixado">Baixados</span>
    </div>
  </div>

  <div class="distribuicao" role="img" aria-label="Distribuição da frota por situação">
    <span class="ativo"   style="width: <?= $pct($ativos) ?>%"></span>
    <span class="manut"   style="width: <?= $pct($emManut) ?>%"></span>
    <span class="baixado" style="width: <?= $pct($baixados) ?>%"></span>
  </div>
  <div class="legenda">
    <span><?= $pct($ativos) ?>% ativos</span>
    <span><?= $pct($emManut) ?>% em manutenção</span>
    <span><?= $pct($baixados) ?>% baixados</span>
  </div>
</section>

<div class="duas-colunas">

  <!-- ===== Em manutenção agora ===== -->
  <section class="bloco">
    <h2>Em manutenção agora</h2>

    <?php if ($paradosAgora): ?>
    <div class="tabela-rolagem">
      <table>
        <thead>
          <tr><th>Placa</th><th>Modelo</th><th>Unidade</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($paradosAgora as $v): ?>
          <tr>
            <td><?= h($v['placa']) ?></td>
            <td><?= h($v['modelo']) ?></td>
            <td><?= h($v['unidade']) ?></td>
            <td>
              <a class="botao sec pequeno" href="manutencoes.php?veiculo=<?= (int)$v['id'] ?>">Histórico</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <p class="vazio">Nenhum veículo em manutenção no momento.</p>
    <?php endif; ?>
  </section>

  <!-- ===== Últimas manutenções ===== -->
  <section class="bloco">
    <h2>Últimas manutenções</h2>

    <?php if ($recentes): ?>
    <div class="tabela-rolagem">
      <table>
        <thead>
          <tr><th>Data</th><th>Veículo</th><th>Serviço</th><th class="num">Custo</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentes as $m): ?>
            <?php $veic = buscarVeiculo($veiculos, $m['veiculo_id']); ?>
            <tr>
              <td><?= dataBR($m['data']) ?></td>
              <td><?= $veic ? h($veic['placa']) : 'Removido' ?></td>
              <td><?= h($m['descricao']) ?></td>
              <td class="num"><?= moeda($m['custo']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="resumo-relatorio">
      Gasto total registrado: <strong><?= moeda($gastoTotal) ?></strong>
      &middot; <a href="manutencoes.php">Ver todas</a>
    </p>
    <?php else: ?>
      <p class="vazio">Ainda não há manutenções registradas.</p>
    <?php endif; ?>
  </section>

</div>

<?php include 'includes/footer.php'; ?>