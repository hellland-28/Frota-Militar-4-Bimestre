<?php
require 'includes/auth.php';
require 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manutencoes.php');
    exit;
}

$id         = isset($_POST['id'])         ? (int)$_POST['id']         : 0;   // 0 = registro novo
$veiculoId  = isset($_POST['veiculo_id']) ? (int)$_POST['veiculo_id'] : 0;
$data       = trim(isset($_POST['data'])      ? $_POST['data']      : '');
$descricao  = trim(isset($_POST['descricao']) ? $_POST['descricao'] : '');
$custoTexto = trim(isset($_POST['custo'])     ? $_POST['custo']     : '');

$erros = [];

if ($veiculoId <= 0) {
    $erros[] = 'Selecione o veículo.';
} else {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM veiculos WHERE id = ?');
    $stmt->execute([$veiculoId]);
    if ((int)$stmt->fetchColumn() === 0) {
        $erros[] = 'O veículo selecionado não existe.';
    }
}

$dt = DateTime::createFromFormat('Y-m-d', $data);
if (!$dt || $dt->format('Y-m-d') !== $data) {
    $erros[] = 'Informe uma data válida.';
}

if ($descricao === '') {
    $erros[] = 'Descreva o serviço realizado.';
}

// Custo em branco vale 0
$custo = 0.0;
if ($custoTexto !== '') {
    if (!is_numeric($custoTexto) || (float)$custoTexto < 0) {
        $erros[] = 'O custo deve ser um número maior ou igual a zero.';
    } else {
        $custo = (float)$custoTexto;
    }
}

if (empty($erros)) {
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE manutencoes
                               SET veiculo_id = ?, data = ?, descricao = ?, custo = ?
                               WHERE id = ?');
        $stmt->execute([$veiculoId, $data, $descricao, $custo, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO manutencoes (veiculo_id, data, descricao, custo)
                               VALUES (?, ?, ?, ?)');
        $stmt->execute([$veiculoId, $data, $descricao, $custo]);
    }

    header('Location: manutencoes.php');
    exit;
}

// Deu erro: volta para o formulário mostrando a mensagem e mantendo o que foi digitado
$_SESSION['erro']   = implode(' ', $erros);
$_SESSION['antigo'] = [
    'veiculo_id' => $veiculoId, 'data' => $data,
    'descricao' => $descricao, 'custo' => $custoTexto,
];
header('Location: manutencao_form.php' . ($id > 0 ? '?id=' . $id : ''));
exit;
