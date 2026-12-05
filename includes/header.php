<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$titulo = isset($titulo) ? $titulo : 'SGFM | Sistema de Frotas';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($titulo) ?> | SGFM</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>