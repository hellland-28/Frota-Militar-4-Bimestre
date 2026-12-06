<?php
require 'includes/auth.php';
require 'includes/conexao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Não apaga veículo que tem histórico de manutenção (preserva os registros)
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM manutencoes WHERE veiculo_id = ?');
    $stmt->execute([$id]);
    $qtd = (int)$stmt->fetchColumn();

    if ($qtd > 0) {
        $_SESSION['erro'] = 'Este veículo tem ' . $qtd . ' manutenção(ões) registrada(s). '
                          . 'Exclua esses registros antes ou mude a situação do veículo para Baixado.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM veiculos WHERE id = ?');
        $stmt->execute([$id]);
    }
}

header('Location: veiculos.php');
exit;
