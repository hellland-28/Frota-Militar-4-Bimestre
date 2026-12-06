<?php
require 'includes/auth.php';
require 'includes/conexao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM manutencoes WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: manutencoes.php');
exit;
