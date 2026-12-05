# SGFM - Sistema de Gestão de Frota Militar

Trabalho da disciplina de [nome da disciplina], com [nome do professor].

Sistema web para controle de viaturas militares: cadastro de veículos, registro de manutenções e relatórios. Roda localmente, sem API e sem banco externo.

**Integrantes**
- [Nome] - interface (HTML, CSS e PHP das telas)
- [Nome] - banco de dados e persistência (SQLite)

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

1. Instale o PHP e deixe a pasta dele no `Path` do Windows. Confira
