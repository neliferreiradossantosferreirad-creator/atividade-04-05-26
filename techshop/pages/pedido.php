<?php
session_start();
require_once "../config/dados.php";
$titulo_pagina = "Pedido Confirmado — TechShop";

$codigo = $_SESSION["pedido_confirmado"] ?? null;
if (!$codigo) { header("Location: ../index.php"); exit; }
unset($_SESSION["pedido_confirmado"]);

require_once "../includes/header.php";
$usuario = $_SESSION["usuario"];
?>

<div class="container">
  <div style="max-width:560px;margin:48px auto;text-align:center">
    <div class="card">
      <div style="font-size:64px;margin-bottom:16px">🎉</div>
      <h1 style="font-size:24px;margin-bottom:8px">Pedido confirmado!</h1>
      <p style="color:#888;margin-bottom:20px">
        Obrigado, <strong><?= explode(" ",$usuario["nome"])[0] ?></strong>!<br>
        Seu pedido foi registrado com sucesso.
      </p>
      <div style="background:#f8f8f8;border-radius:8px;padding:16px;margin-bottom:20px">
        <div style="font-size:12px;color:#888;margin-bottom:4px">Código do pedido</div>
        <div style="font-family:monospace;font-size:24px;font-weight:bold;color:#1a1a2e;letter-spacing:3px">
          <?= $codigo ?>
        </div>
        <div style="font-size:12px;color:#aaa;margin-top:6px">
          <?= date("d/m/Y \à\s H:i") ?>
        </div>
      </div>
      <a href="../index.php" class="btn btn-primary" style="padding:12px 28px">Continuar comprando</a>
    </div>
  </div>
</div>

<?php require_once "../includes/footer.php"; ?>
