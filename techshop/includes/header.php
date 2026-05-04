<?php
// includes/header.php
$pagina_atual = basename($_SERVER["PHP_SELF"], ".php");
$carrinho     = $_SESSION["carrinho"] ?? [];
$qtd_carrinho = array_sum($carrinho);
$usuario      = $_SESSION["usuario"] ?? null;

// Base dinâmica: páginas dentro de /pages/ sobem um nível
$em_pages = str_contains(str_replace("\\","/",$_SERVER["PHP_SELF"]), "/pages/");
$base     = $em_pages ? "../" : "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $titulo_pagina ?? NOME_LOJA ?></title>
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>

<div class="topbar">
  <a href="<?= $base ?>index.php" class="marca" style="text-decoration:none">⚡ <?= NOME_LOJA ?></a>
  <nav>
    <a href="<?= $base ?>index.php"               class="<?= $pagina_atual==='index'   ?'ativo':'' ?>">Início</a>
    <a href="<?= $base ?>pages/vitrine.php"        class="<?= $pagina_atual==='vitrine' ?'ativo':'' ?>">Produtos</a>
    <a href="<?= $base ?>pages/contato.php"        class="<?= $pagina_atual==='contato' ?'ativo':'' ?>">Contato</a>
    <?php if ($usuario && $usuario["perfil"]==="admin"): ?>
    <a href="<?= $base ?>pages/admin.php"          class="<?= $pagina_atual==='admin'   ?'ativo':'' ?>">Admin</a>
    <?php endif; ?>
    <?php if ($usuario): ?>
      <span class="user-info">Olá, <?= explode(" ",$usuario["nome"])[0] ?></span>
      <a href="<?= $base ?>pages/logout.php" style="color:#aaa;margin-left:12px;font-size:12px">Sair</a>
    <?php else: ?>
      <a href="<?= $base ?>pages/login.php"        class="<?= $pagina_atual==='login'   ?'ativo':'' ?>">Login</a>
    <?php endif; ?>
    <a href="<?= $base ?>pages/carrinho.php" class="carrinho-icon">
      🛒 <?= $qtd_carrinho > 0 ? $qtd_carrinho : "" ?> Carrinho
    </a>
  </nav>
</div>
