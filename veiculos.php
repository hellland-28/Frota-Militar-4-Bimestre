<?php
require 'includes/auth.php';
require 'includes/funcoes.php';
require 'includes/conexao.php';

$titulo = 'Gestão de veículos';
$pagina = 'gestao';

// Mensagem deixada por outra página (ex.: tentativa de excluir veículo com manutenções)
$erro = isset($_SESSION['erro']) ? $_SESSION['erro'] : '';
unset($_SESSION['erro']);

// Todos os veículos (para o contador "X de Y")
$veiculos = $pdo->query('SELECT * FROM veiculos ORDER BY placa')->fetchAll();

// Filtros vindos da URL (formulário method="get")
$busca   = isset($_GET['busca'])  ? trim($_GET['busca']) : '';
$fStatus = isset($_GET['status']) ? $_GET['status']      : '';

$sql    = 'SELECT * FROM veiculos WHERE 1 = 1';
$params = [];

if ($busca !== '') {
    $sql     .= ' AND (placa LIKE ? OR modelo LIKE ?)';
    $params[] = '%' . $busca . '%';
    $params[] = '%' . $busca . '%';
}
if ($fStatus !== '') {
    $sql     .= ' AND status = ?';
    $params[] = $fStatus;
}
$sql .= ' ORDER BY placa';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$filtrados = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/menu.php';
?>



<div class="cabecalho-pagina">
  <div>
    <h1>Gestão de veículos</h1>
    <p><?= count($filtrados) ?> de <?= count($veiculos) ?> veículos</p>
  </div>
  <a class="botao" href="veiculo_form.php">Cadastrar veículo</a>
</div>

<?php if ($erro): ?>
  <div class="erro" role="alert"><?= h($erro) ?></div>
<?php endif; ?>

<form class="filtros" method="get" action="veiculos.php">
  <div class="campo">
    <label for="busca">Buscar</label>
    <input type="text" id="busca" name="busca" placeholder="Placa ou modelo" value="<?= h($busca) ?>">
  </div>
  <div class="campo">
    <label for="status">Situação</label>
    <select id="status" name="status">
      <option value="">Todas</option>
      <?php foreach ($statusLista as $s): ?>
        <option<?= $s === $fStatus ? ' selected' : '' ?>><?= h($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="botao">Filtrar</button>
  <a class="botao sec" href="veiculos.php">Limpar</a>
</form>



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
        <th>Ações</th>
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
        <td class="acoes">
          <a class="botao sec pequeno" href="veiculo_form.php?id=<?= (int)$v['id'] ?>">Editar</a>
          <a class="botao perigo pequeno" href="veiculo_excluir.php?id=<?= (int)$v['id'] ?>"
             onclick="return confirm('Excluir o veículo <?= h($v['placa']) ?>?');">Excluir</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
  <p class="vazio">Nenhum veículo encontrado com esses filtros. Ajuste a busca ou clique em Limpar.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>