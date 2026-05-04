<?php
session_start();
require_once "../config/dados.php";
$titulo_pagina = "Produtos — TechShop";
require_once "../includes/header.php";

$produtos   = $GLOBALS["produtos"];
$categorias = array_unique(array_column($produtos,"categoria"));
sort($categorias);

// Filtro por categoria
$cat_filtro = isset($_GET["cat"]) ? sanitizar($_GET["cat"]) : "";
if ($cat_filtro) {
    $produtos = array_filter($produtos, fn($p) => $p["categoria"] === $cat_filtro);
}

// Ordenação
$ordem = $_GET["ordem"] ?? "padrao";
switch ($ordem) {
    case "menor":  usort($produtos, fn($a,$b) => $a["preco"]    <=> $b["preco"]);    break;
    case "maior":  usort($produtos, fn($a,$b) => $b["preco"]    <=> $a["preco"]);    break;
    case "avalia": usort($produtos, fn($a,$b) => $b["avaliacao"]<=> $a["avaliacao"]);break;
    case "nome":   usort($produtos, fn($a,$b) => strcmp($a["nome"],$b["nome"]));      break;
}
?>

<div class="container">
  <h1 style="margin-bottom:18px;font-size:20px">
    🛍️ Produtos <?= $cat_filtro ? "· $cat_filtro" : "" ?>
    <span style="font-size:13px;font-weight:normal;color:#888">(<?= count($produtos) ?> encontrados)</span>
  </h1>

  <!-- Filtros -->
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;align-items:center">
    <a href="vitrine.php" class="btn btn-sm <?= !$cat_filtro?'btn-primary':'btn-outline' ?>">Todos</a>
    <?php foreach ($categorias as $cat): ?>
      <a href="?cat=<?= urlencode($cat) ?>&ordem=<?= $ordem ?>"
         class="btn btn-sm <?= $cat_filtro===$cat?'btn-primary':'btn-outline' ?>">
        <?= $cat ?>
      </a>
    <?php endforeach; ?>

    <div style="margin-left:auto;display:flex;align-items:center;gap:8px">
      <span style="font-size:12px;color:#888">Ordenar:</span>
      <select onchange="location='?cat=<?= urlencode($cat_filtro) ?>&ordem='+this.value"
              style="padding:5px 10px;border:1px solid #ddd;border-radius:6px;font-size:13px">
        <option value="padrao"  <?= $ordem==='padrao' ?'selected':''?>>Padrão</option>
        <option value="menor"   <?= $ordem==='menor'  ?'selected':''?>>Menor preço</option>
        <option value="maior"   <?= $ordem==='maior'  ?'selected':''?>>Maior preço</option>
        <option value="avalia"  <?= $ordem==='avalia' ?'selected':''?>>Avaliação</option>
        <option value="nome"    <?= $ordem==='nome'   ?'selected':''?>>Nome A-Z</option>
      </select>
    </div>
  </div>

  <!-- Grade de produtos -->
  <div class="grid-4">
    <?php foreach ($produtos as $p): ?>
      <div class="prod-card <?= $p["estoque"]===0?'prod-indisponivel':'' ?>">

        <?php if ($p["estoque"]===0): ?>
          <span class="prod-badge">Esgotado</span>
        <?php elseif ($p["estoque"]<=3): ?>
          <span class="prod-badge warn">Últimas <?= $p["estoque"] ?>un</span>
        <?php endif; ?>

        <?= imgProduto($p["img"], $p["nome"], "prod-img", "../") ?>
        <div class="prod-cat"><?= $p["categoria"] ?></div>
        <div class="prod-nome"><?= $p["nome"] ?></div>
        <div class="prod-avaliacao"><?= stars($p["avaliacao"]) ?> <?= $p["avaliacao"] ?></div>
        <div class="prod-desc"><?= $p["descricao"] ?></div>
        <div class="prod-preco"><?= moeda($p["preco"]) ?></div>

        <?php if ($p["estoque"]>0): ?>
          <div style="display:flex;gap:6px">
            <a href="produto.php?id=<?= $p["id"] ?>" class="btn btn-outline btn-sm">Detalhes</a>
            <form method="POST" action="carrinho.php" style="flex:1">
              <input type="hidden" name="acao"    value="adicionar">
              <input type="hidden" name="prod_id" value="<?= $p["id"] ?>">
              <input type="hidden" name="qtd"     value="1">
              <button class="btn btn-primary btn-sm btn-block">+ Carrinho</button>
            </form>
          </div>
        <?php else: ?>
          <span style="font-size:12px;color:#e63946">Produto indisponível</span>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (empty($produtos)): ?>
    <div class="alerta alerta-warn">Nenhum produto encontrado para esta categoria.</div>
  <?php endif; ?>

</div>

<?php require_once "../includes/footer.php"; ?>
