# SGFM - Sistema de Gestão de Frota Militar

Trabalho da disciplina de [nome da disciplina], com [nome do professor].

Sistema web para controle de viaturas militares: cadastro de veículos, registro de manutenções e relatórios. Roda localmente, sem API e sem banco externo.

**Integrantes**
- [Flavio] - interface (HTML, CSS e PHP das telas)
- [André] - banco de dados e persistência (SQLite)

## Funcionalidades

- Login com sessão: depois de entrar, o usuário navega sem precisar fazer login de novo
- Cadastro de usuários
- Início com resumo da frota (total, ativos, em manutenção e baixados)
- Gestão de veículos: listagem, busca, cadastro, edição e exclusão
- Manutenção: histórico de serviços por veículo, com custo, cadastro, edição e exclusão
- Relatórios:
  - Veículos da frota, com filtro por situação, tipo e unidade
  - Gasto com manutenção por veículo
  - Impressão pelo navegador

## Tecnologias

- PHP 8 (servidor embutido, sem Laragon)
- SQLite com PDO
- HTML e CSS puros

## Como executar

1. Instale o PHP e deixe a pasta dele no `Path` do Windows. Confira com `php -v`.
2. Ative o SQLite no `php.ini`: copie `php.ini-development` para `php.ini` e tire o `;` do começo das linhas `extension_dir = "ext"`, `extension=pdo_sqlite` e `extension=sqlite3`. Confira com `php -m`.
3. Na pasta do projeto, rode:

```
php -S localhost:8000
```

4. Abra `http://localhost:8000` no navegador.

**Login temporário** (enquanto o banco não está ligado): usuário `admin`, senha `1234`.

## Estrutura

```
sgfm/
├── index.php              Início (resumo da frota)
├── login.php              Entrar
├── logout.php             Sair
├── cadastro.php           Cadastro de usuário
├── veiculos.php           Gestão de veículos (lista)
├── veiculo_form.php       Cadastro e edição de veículo
├── manutencoes.php        Manutenções (lista)
├── manutencao_form.php    Cadastro e edição de manutenção
├── relatorios.php         Relatórios
├── css/
│   └── estilo.css
├── img/
│   └── banner.jpg
└── includes/
    ├── auth.php           Controle de sessão (protege as páginas)
    ├── funcoes.php        Funções de apoio
    ├── dados_exemplo.php  Dados de exemplo (será substituído pelo banco)
    ├── header.php
    ├── menu.php
    └── footer.php
```

## Banco de dados

SQLite, em um único arquivo (`frota.db`, criado automaticamente e fora do Git).

- `usuarios`: `id`, `nome`, `login` (único), `senha` (guardada com `password_hash`)
- `veiculos`: `id`, `placa` (única), `tipo`, `modelo`, `ano`, `unidade`, `status`
- `manutencoes`: `id`, `veiculo_id` (chave estrangeira), `data`, `descricao`, `custo`

Valores de `status`: `Ativo`, `Em manutenção`, `Baixado`.

Os nomes dos campos dos formulários são iguais aos nomes das colunas.

## Situação do projeto

| Item | Situação |
|---|---|
| Telas e layout | Pronto |
| Controle de sessão | Pronto |
| Validação do cadastro de usuário | Pronto |
| `includes/conexao.php` | Pendente |
| Salvar e excluir veículos | Pendente |
| Salvar e excluir manutenções | Pendente |
| Login e cadastro ligados ao banco | Pendente |
| Telas lendo do banco (no lugar de `dados_exemplo.php`) | Pendente |

## Observações

- Todas as consultas ao banco devem usar `prepare` + `execute`, sem juntar variáveis direto no SQL.
- Os pontos que dependem do banco estão marcados com `TODO` nos arquivos.
