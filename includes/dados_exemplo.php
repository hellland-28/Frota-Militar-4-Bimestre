<?php
// Dados de exemplo. Quando o banco ficar pronto, estes arrays são trocados por consultas.

$tipos       = ['Viatura leve', 'Caminhão', 'Blindado', 'Ambulância', 'Motocicleta'];
$statusLista = ['Ativo', 'Em manutenção', 'Baixado'];
$unidades    = ['1º Batalhão de Infantaria', 'Companhia de Comando', '5º Batalhão de Engenharia', 'Pelotão de Saúde'];

$veiculos = [
    ['id' => 1, 'placa' => 'EB 10-482', 'tipo' => 'Viatura leve', 'modelo' => 'Agrale Marruá AM 21',   'ano' => 2019, 'unidade' => '1º Batalhão de Infantaria',  'status' => 'Ativo'],
    ['id' => 2, 'placa' => 'EB 11-207', 'tipo' => 'Caminhão',     'modelo' => 'Mercedes-Benz Atego',    'ano' => 2017, 'unidade' => '5º Batalhão de Engenharia', 'status' => 'Em manutenção'],
    ['id' => 3, 'placa' => 'EB 12-933', 'tipo' => 'Blindado',     'modelo' => 'Guarani VBTP-MR',        'ano' => 2021, 'unidade' => '1º Batalhão de Infantaria',  'status' => 'Ativo'],
    ['id' => 4, 'placa' => 'EB 13-041', 'tipo' => 'Ambulância',   'modelo' => 'Mercedes-Benz Sprinter', 'ano' => 2020, 'unidade' => 'Pelotão de Saúde',           'status' => 'Ativo'],
    ['id' => 5, 'placa' => 'EB 14-778', 'tipo' => 'Motocicleta',  'modelo' => 'Honda XRE 300',          'ano' => 2022, 'unidade' => 'Companhia de Comando',       'status' => 'Ativo'],
    ['id' => 6, 'placa' => 'EB 09-356', 'tipo' => 'Blindado',     'modelo' => 'Urutu EE-11',            'ano' => 1998, 'unidade' => '5º Batalhão de Engenharia', 'status' => 'Baixado'],
];

$manutencoes = [
    ['id' => 1, 'veiculo_id' => 2, 'data' => '2026-11-28', 'descricao' => 'Troca de embreagem',           'custo' => 4850.00],
    ['id' => 2, 'veiculo_id' => 1, 'data' => '2026-11-10', 'descricao' => 'Troca de óleo e filtros',      'custo' => 640.00],
    ['id' => 3, 'veiculo_id' => 3, 'data' => '2026-10-30', 'descricao' => 'Inspeção de blindagem',        'custo' => 9200.00],
    ['id' => 4, 'veiculo_id' => 2, 'data' => '2026-09-14', 'descricao' => 'Troca de pneus',               'custo' => 5600.00],
    ['id' => 5, 'veiculo_id' => 4, 'data' => '2026-09-02', 'descricao' => 'Manutenção do ar-condicionado', 'custo' => 980.00],
    ['id' => 6, 'veiculo_id' => 5, 'data' => '2026-08-19', 'descricao' => 'Revisão geral',                'custo' => 1250.50],
];