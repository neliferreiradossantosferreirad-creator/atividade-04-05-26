<?php
session_start();
require_once "config/dados.php";
$titulo_pagina = "TechShop — Início";
require_once "includes/header.php";

// Destaques: top 4 por avaliação
$destaques = $GLOBALS["produtos"];
usort($destaques, fn($a,$b) => $b["avaliacao"] <=> $a["avaliacao"]);
$destaques = array_slice($destaques, 0, 4);

// Stats
$total_prods  = count($GLOBALS["produtos"]);
$disponiveis  = count(array_filter($GLOBALS["produtos"], fn($p)=>$p["estoque"]>0));
$categorias   = count(array_unique(array_column($GLOBALS["produtos"],"categoria")));
?>

<div class="container">

  <!-- Hero -->
  <div class="hero">
    <h1>Bem-vindo à <?= NOME_LOJA ?></h1>
    <p>Os melhores periféricos e acessórios tech com entrega rápida</p>
    <a href="pages/vitrine.php" class="btn btn-primary" style="font-size:15px;padding:12px 28px">
      Ver todos os produtos →
    </a>
  </div>

  <!-- KPIs rápidos -->
  <div class="grid-4" style="margin-bottom:28px">
    <?php
    $kpis = [
      ["💻","$total_prods","Produtos"],
      ["✅","$disponiveis","Disponíveis"],
      ["🏷️","$categorias","Categorias"],
      ["🚚",moeda(FRETE_FIXO),"Frete padrão"],
    ];
    foreach ($kpis as $k):
    ?>
      <div class="card" style="text-align:center">
        <div style="font-size:28px"><?= $k[0] ?></div>
        <div style="font-size:22px;font-weight:bold;color:#e63946;margin:4px 0"><?= $k[1] ?></div>
        <div style="font-size:12px;color:#aaa"><?= $k[2] ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Destaques -->
  <h2 style="margin-bottom:16px;font-size:18px">⭐ Destaques</h2>
  <div class="grid-4" style="margin-bottom:28px">
    <?php foreach ($destaques as $p): ?>
      <div class="prod-card <?= $p["estoque"]===0?'prod-indisponivel':'' ?>">
        <?php if ($p["estoque"]===0): ?>
          <span class="prod-badge">Esgotado</span>
        <?php elseif ($p["estoque"]<=3): ?>
          <span class="prod-badge warn">Últimas <?= $p["estoque"] ?>un</span>
        <?php endif; ?>
        <?= imgProduto($p["img"], $p["nome"], "prod-img") ?>
        <div class="prod-cat"><?= $p["categoria"] ?></div>
        <div class="prod-nome"><?= $p["nome"] ?></div>
        <div class="prod-avaliacao"><?= stars($p["avaliacao"]) ?> <?= $p["avaliacao"] ?></div>
        <div class="prod-preco"><?= moeda($p["preco"]) ?></div>
        <a href="pages/produto.php?id=<?= $p["id"] ?>" class="btn btn-outline btn-sm">Ver produto</a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Banner cupons -->
  <div class="card" style="background:#1a1a2e;color:#fff;text-align:center;margin-bottom:28px">
    <p style="font-size:18px;font-weight:bold;margin-bottom:12px">🏷️ Cupons de desconto disponíveis</p>
    <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap">
      <?php foreach ($GLOBALS["cupons"] as $cod => $c): ?>
        <div style="background:#fff1;border:1px dashed #e63946;border-radius:8px;padding:8px 18px">
          <div style="font-family:monospace;font-size:16px;font-weight:bold;color:#e63946"><?= $cod ?></div>
          <div style="font-size:12px;color:#aaa"><?= $c["descricao"] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<?php require_once "includes/footer.php"; ?>
