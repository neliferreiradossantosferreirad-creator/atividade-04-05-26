<?php
session_start();
require_once "../config/dados.php";

$id = (int)($_GET["id"] ?? 0);
$p  = getProduto($id);

if (!$p) {
    header("Location: vitrine.php");
    exit;
}

$titulo_pagina = $p["nome"] . " — TechShop";
require_once "../includes/header.php";

// Feedback de adição ao carrinho
$msg = $_SESSION["msg"] ?? null;
unset($_SESSION["msg"]);

// Produtos relacionados (mesma categoria, exceto o atual)
$relacionados = array_filter($GLOBALS["produtos"],
    fn($r) => $r["categoria"]===$p["categoria"] && $r["id"]!==$p["id"]
);
$relacionados = array_slice(array_values($relacionados), 0, 3);
?>

<div class="container">

  <?php if ($msg): ?>
    <div class="alerta alerta-<?= $msg["tipo"] ?>"><?= $msg["texto"] ?></div>
  <?php endif; ?>

  <!-- Breadcrumb -->
  <p style="font-size:12px;color:#aaa;margin-bottom:16px">
    <a href="../index.php">Início</a> ›
    <a href="vitrine.php">Produtos</a> ›
    <a href="vitrine.php?cat=<?= urlencode($p["categoria"]) ?>"><?= $p["categoria"] ?></a> ›
    <?= $p["nome"] ?>
  </p>

  <div class="grid-2" style="margin-bottom:28px">

    <!-- Imagem + info básica -->
    <div class="card" style="text-align:center">
      <?= imgProduto($p["img"], $p["nome"], "prod-img-grande", "../") ?>
      <div style="font-size:12px;color:#aaa"><?= $p["categoria"] ?></div>
      <h1 style="font-size:20px;margin:8px 0"><?= $p["nome"] ?></h1>
      <div style="color:#f4a261;font-size:16px;margin-bottom:6px">
        <?= stars($p["avaliacao"]) ?> <span style="color:#888;font-size:13px"><?= $p["avaliacao"] ?>/5</span>
      </div>
      <p style="color:#666;font-size:14px;line-height:1.6"><?= $p["descricao"] ?></p>
      <div style="margin-top:16px;font-size:12px;color:#aaa">
        <?php if ($p["estoque"]>0): ?>
          <?= badge("✔ Em estoque ({$p['estoque']} un.)","green") ?>
        <?php else: ?>
          <?= badge("✘ Esgotado","red") ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Preço, compra e parcelamento -->
    <div class="card">
      <div style="font-size:34px;font-weight:bold;color:#e63946;margin-bottom:4px">
        <?= moeda($p["preco"]) ?>
      </div>
      <div style="font-size:13px;color:#888;margin-bottom:20px">
        ou em até <?= MAX_PARCELAS ?>x com juros
      </div>

      <?php if ($p["estoque"]>0): ?>
        <form method="POST" action="carrinho.php" style="margin-bottom:20px">
          <input type="hidden" name="acao"    value="adicionar">
          <input type="hidden" name="prod_id" value="<?= $p["id"] ?>">
          <div class="form-group">
            <label>Quantidade</label>
            <input type="number" name="qtd" value="1" min="1" max="<?= $p["estoque"] ?>" style="width:80px">
          </div>
          <button class="btn btn-primary btn-block" style="margin-bottom:8px;padding:12px">
            🛒 Adicionar ao carrinho
          </button>
          <a href="carrinho.php" class="btn btn-secondary btn-block" style="padding:12px">
            Ir direto ao carrinho
          </a>
        </form>
      <?php else: ?>
        <div class="alerta alerta-err" style="margin-bottom:16px">Produto fora de estoque</div>
      <?php endif; ?>

      <!-- Parcelamento -->
      <div style="border-top:1px solid #eee;padding-top:16px">
        <p style="font-size:13px;font-weight:bold;margin-bottom:10px">💳 Parcelamento</p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
          <?php for ($i = 1; $i <= 6; $i++): ?>
            <?php $val = calcularParcela($p["preco"], $i); ?>
            <div style="background:#f8f8f8;border-radius:6px;padding:6px 10px">
              <div style="font-size:11px;color:#888"><?= $i ?>x</div>
              <div style="font-weight:bold;color:#e63946"><?= moeda($val) ?></div>
              <div style="font-size:10px;color:#aaa"><?= $i<=3?"sem juros":"c/ juros" ?></div>
            </div>
          <?php endfor; ?>
        </div>
      </div>

      <!-- Frete -->
      <div style="margin-top:14px;padding:10px;background:#e8f8f5;border-radius:6px;font-size:13px;color:#2a9d8f">
        🚚 Frete grátis para compras acima de <?= moeda(FRETE_GRATIS) ?>
        <?php if ($p["preco"] >= FRETE_GRATIS): ?>
          — <strong>Este produto tem frete grátis!</strong>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Produtos relacionados -->
  <?php if ($relacionados): ?>
    <h2 style="margin-bottom:16px;font-size:16px">Você também pode gostar</h2>
    <div class="grid-3">
      <?php foreach ($relacionados as $r): ?>
        <div class="prod-card">
          <?= imgProduto($r["img"], $r["nome"], "prod-img", "../") ?>
          <div class="prod-nome"><?= $r["nome"] ?></div>
          <div class="prod-preco"><?= moeda($r["preco"]) ?></div>
          <a href="produto.php?id=<?= $r["id"] ?>" class="btn btn-outline btn-sm">Ver</a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<?php require_once "../includes/footer.php"; ?>
