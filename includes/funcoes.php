<?php
function h($texto) {

    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');

    }

function classeStatus($status) {

    $mapa = [
        'Ativo'         => 'ativo',
        'Em manutenção' => 'manut',
        'Baixado'       => 'baixado',
    ];

    return isset($mapa[$status]) ? $mapa[$status] : 'ativo';
}

function dataBR($data) {
    return date('d/m/Y', strtotime($data));
}

function moeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function buscarVeiculo($veiculos, $id) {
    foreach ($veiculos as $v) {
        if ((int)$v['id'] === (int)$id) {
            return $v;
        }
    }
    return null;
}