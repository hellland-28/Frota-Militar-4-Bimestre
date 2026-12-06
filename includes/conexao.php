<?php
// Conexão com o banco SQLite (arquivo frota.db na raiz do projeto).
// Na primeira execução o arquivo e as tabelas são criados automaticamente.

// Traz também $tipos, $statusLista e $unidades para quem incluir este arquivo.
require_once __DIR__ . '/listas.php';

if (!extension_loaded('pdo_sqlite')) {
    die('A extensão pdo_sqlite do PHP não está ativada. Veja o README, seção "Antes de rodar".');
}

$arquivoBanco = __DIR__ . '/../frota.db';
$bancoNovo    = !file_exists($arquivoBanco);

$pdo = new PDO('sqlite:' . $arquivoBanco);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');   // o SQLite só respeita chave estrangeira com isto ligado

$pdo->exec('CREATE TABLE IF NOT EXISTS usuarios (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  login TEXT NOT NULL UNIQUE,
  senha TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS veiculos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  placa TEXT NOT NULL UNIQUE,
  tipo TEXT NOT NULL,
  modelo TEXT NOT NULL,
  ano INTEGER,
  unidade TEXT,
  status TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS manutencoes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  veiculo_id INTEGER NOT NULL,
  data TEXT NOT NULL,
  descricao TEXT NOT NULL,
  custo REAL,
  FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
)');

// Usuário inicial: sem tela de cadastro, o sistema precisa de ao menos um login.
// Login: admin / Senha: 1234  (troque depois, se quiser)
if ((int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() === 0) {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, login, senha) VALUES (?, ?, ?)');
    $stmt->execute(['Administrador', 'admin', password_hash('1234', PASSWORD_DEFAULT)]);
}

// Dados de demonstração: só entram quando o banco acaba de ser criado.
// Para começar sem eles, apague este bloco inteiro.
if ($bancoNovo) {
    $demoVeiculos = [
        [1, 'EB 10-482', 'Viatura leve', 'Agrale Marruá AM 21',   2019, '1º Batalhão de Infantaria',  'Ativo'],
        [2, 'EB 11-207', 'Caminhão',     'Mercedes-Benz Atego',    2017, '5º Batalhão de Engenharia', 'Em manutenção'],
        [3, 'EB 12-933', 'Blindado',     'Guarani VBTP-MR',        2021, '1º Batalhão de Infantaria',  'Ativo'],
        [4, 'EB 13-041', 'Ambulância',   'Mercedes-Benz Sprinter', 2020, 'Pelotão de Saúde',           'Ativo'],
        [5, 'EB 14-778', 'Motocicleta',  'Honda XRE 300',          2022, 'Companhia de Comando',       'Ativo'],
        [6, 'EB 09-356', 'Blindado',     'Urutu EE-11',            1998, '5º Batalhão de Engenharia', 'Baixado'],
    ];
    $demoManutencoes = [
        [2, '2026-11-28', 'Troca de embreagem',           4850.00],
        [1, '2026-11-10', 'Troca de óleo e filtros',       640.00],
        [3, '2026-10-30', 'Inspeção de blindagem',        9200.00],
        [2, '2026-09-14', 'Troca de pneus',               5600.00],
        [4, '2026-09-02', 'Manutenção do ar-condicionado', 980.00],
        [5, '2026-08-19', 'Revisão geral',                1250.50],
    ];

    $pdo->beginTransaction();
    $stmtV = $pdo->prepare('INSERT INTO veiculos (id, placa, tipo, modelo, ano, unidade, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
    foreach ($demoVeiculos as $linha) {
        $stmtV->execute($linha);
    }
    $stmtM = $pdo->prepare('INSERT INTO manutencoes (veiculo_id, data, descricao, custo) VALUES (?, ?, ?, ?)');
    foreach ($demoManutencoes as $linha) {
        $stmtM->execute($linha);
    }
    $pdo->commit();
}