<?php
require 'includes/auth.php';
require 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: veiculos.php');
    exit;
}

$id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;   // 0 = cadastro novo
$placa    = strtoupper(trim(isset($_POST['placa'])   ? $_POST['placa']   : ''));
$tipo     = trim(isset($_POST['tipo'])    ? $_POST['tipo']    : '');
$modelo   = trim(isset($_POST['modelo'])  ? $_POST['modelo']  : '');
$anoTexto = trim(isset($_POST['ano'])     ? $_POST['ano']     : '');
$unidade  = trim(isset($_POST['unidade']) ? $_POST['unidade'] : '');
$status   = trim(isset($_POST['status'])  ? $_POST['status']  : '');

$erros = [];

if ($placa === '' || $tipo === '' || $modelo === '' || $unidade === '' || $status === '') {
    $erros[] = 'Preencha placa, tipo, modelo, unidade e situação.';
}
if (strlen($placa) > 10) {
    $erros[] = 'A placa pode ter no máximo 10 caracteres.';
}
if ($tipo !== '' && !in_array($tipo, $tipos, true)) {
    $erros[] = 'Tipo de veículo inválido.';
}
if ($unidade !== '' && !in_array($unidade, $unidades, true)) {
    $erros[] = 'Unidade inválida.';
}
if ($status !== '' && !in_array($status, $statusLista, true)) {
    $erros[] = 'Situação inválida.';
}

$ano = null;
if ($anoTexto !== '') {
    if (!ctype_digit($anoTexto) || (int)$anoTexto < 1950 || (int)$anoTexto > 2100) {
        $erros[] = 'O ano deve estar entre 1950 e 2100.';
    } else {
        $ano = (int)$anoTexto;
    }
}

if (empty($erros)) {
    try {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE veiculos
                                   SET placa = ?, tipo = ?, modelo = ?, ano = ?, unidade = ?, status = ?
                                   WHERE id = ?');
            $stmt->execute([$placa, $tipo, $modelo, $ano, $unidade, $status, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO veiculos (placa, tipo, modelo, ano, unidade, status)
                                   VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$placa, $tipo, $modelo, $ano, $unidade, $status]);
        }

        header('Location: veiculos.php');
        exit;
    } catch (PDOException $e) {
        // 23000 = violação de UNIQUE (placa repetida)
        if ($e->getCode() === '23000') {
            $erros[] = 'Já existe um veículo cadastrado com essa placa.';
        } else {
            throw $e;
        }
    }
}

// Deu erro: volta para o formulário mostrando a mensagem e mantendo o que foi digitado
$_SESSION['erro']   = implode(' ', $erros);
$_SESSION['antigo'] = [
    'placa' => $placa, 'tipo' => $tipo, 'modelo' => $modelo,
    'ano' => $anoTexto, 'unidade' => $unidade, 'status' => $status,
];
header('Location: veiculo_form.php' . ($id > 0 ? '?id=' . $id : ''));
exit;
