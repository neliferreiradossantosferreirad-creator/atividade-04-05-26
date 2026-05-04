<?php
session_start();
require_once "../config/dados.php";
$titulo_pagina = "Carrinho — TechShop";

// ── Processar ações ──────────────────────────────────────────
$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";

switch ($acao) {

    case "adicionar":
        $id  = (int)($_POST["prod_id"] ?? 0);
        $qtd = max(1, (int)($_POST["qtd"] ?? 1));
        $p   = getProduto($id);
        if ($p && $p["estoque"] > 0) {
            $atual = $_SESSION["carrinho"][$id] ?? 0;
            $nova  = min($atual + $qtd, $p["estoque"]);
            $_SESSION["carrinho"][$id] = $nova;
            $_SESSION["msg"] = ["tipo"=>"ok","texto"=>"✔ {$p['nome']} adicionado ao carrinho!"];
        }
        header("Location: carrinho.php");
        exit;

    case "remover":
        $id = (int)($_GET["id"] ?? 0);
        unset($_SESSION["carrinho"][$id]);
        header("Location: carrinho.php");
        exit;

    case "atualizar":
        foreach ($_POST["qtd"] ?? [] as $id => $qtd) {
            $id  = (int)$id;
            $qtd = (int)$qtd;
            $p   = getProduto($id);
            if ($p && $qtd > 0)
                $_SESSION["carrinho"][$id] = min($qtd, $p["estoque"]);
            elseif ($qtd <= 0)
                unset($_SESSION["carrinho"][$id]);
        }
        header("Location: carrinho.php");
        exit;

    case "limpar":
        $_SESSION["carrinho"] = [];
        unset($_SESSION["cupom"]);
        header("Location: carrinho.php");
        exit;

    case "cupom":
        $codigo = sanitizar($_POST["cupom"] ?? "");
        $subtotal = calcularCarrinho($_SESSION["carrinho"] ?? []);
        $resultado = aplicarCupom($subtotal, $codigo);
        if ($resultado["ok"])
            $_SESSION["cupom"] = ["codigo"=>strtoupper($codigo),"desconto"=>$resultado["desconto"],"msg"=>$resultado["msg"]];
        else
            $_SESSION["cupom_erro"] = $resultado["msg"];
        header("Location: carrinho.php");
        exit;

    case "finalizar":
        if (empty($_SESSION["carrinho"])) break;
        if (!isset($_SESSION["usuario"])) {
            $_SESSION["msg"] = ["tipo"=>"warn","texto"=>"⚠️ Faça login para finalizar o pedido."];
            header("Location: login.php?redirect=carrinho.php");
            exit;
        }
        // Simula geração do pedido
        $cod = "PED-" . strtoupper(substr(bin2hex(random_bytes(3)),0,6));
        $_SESSION["pedido_confirmado"] = $cod;
        $_SESSION["carrinho"] = [];
        unset($_SESSION["cupom"]);
        header("Location: pedido.php");
        exit;
}

require_once "../includes/header.php";

$carrinho = $_SESSION["carrinho"] ?? [];
$cupom    = $_SESSION["cupom"]    ?? null;
$cupom_erro = $_SESSION["cupom_erro"] ?? null;
unset($_SESSION["cupom_erro"]);

$msg = $_SESSION["msg"] ?? null;
unset($_SESSION["msg"]);

// Calcular totais
$subtotal = calcularCarrinho($carrinho);
$desconto = $cupom ? $cupom["desconto"] : 0;
$subtotal_desc = $subtotal - $desconto;
$frete    = $subtotal_desc >= FRETE_GRATIS ? 0 : ($subtotal_desc > 0 ? FRETE_FIXO : 0);
$total    = $subtotal_desc + $frete;
?>

<div class="container">
  <h1 style="margin-bottom:20px;font-size:20px">🛒 Carrinho de compras</h1>

  <?php if ($msg): ?>
    <div class="alerta alerta-<?= $msg["tipo"] ?>"><?= $msg["texto"] ?></div>
  <?php endif; ?>

  <?php if (empty($carrinho)): ?>
    <div class="card" style="text-align:center;padding:48px">
      <div style="font-size:48px;margin-bottom:12px">🛒</div>
      <p style="color:#888;margin-bottom:20px">Seu carrinho está vazio.</p>
      <a href="vitrine.php" class="btn btn-primary">Ver produtos</a>
    </div>

  <?php else: ?>
    <div class="grid-2">

      <!-- Itens -->
      <div class="card">
        <h2>Itens (<?= array_sum($carrinho) ?> no total)</h2>

        <form method="POST" action="carrinho.php">
          <input type="hidden" name="acao" value="atualizar">

          <?php foreach ($carrinho as $id => $qtd): ?>
            <?php $p = getProduto($id); if(!$p) continue; ?>
            <div class="carr-item">
              <?= imgProduto($p["img"], $p["nome"], "prod-img-m", "../") ?>
              <div class="carr-info">
                <div class="carr-nome"><?= $p["nome"] ?></div>
                <div class="carr-preco"><?= moeda($p["preco"]) ?> un. · Estoque: <?= $p["estoque"] ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:8px">
                <input type="number" name="qtd[<?= $id ?>]" value="<?= $qtd ?>"
                       min="0" max="<?= $p["estoque"] ?>"
                       style="width:54px;padding:5px;border:1px solid #ddd;border-radius:4px;text-align:center">
                <strong><?= moeda($p["preco"]*$qtd) ?></strong>
                <a href="carrinho.php?acao=remover&id=<?= $id ?>" style="color:#e63946;font-size:18px" title="Remover">✕</a>
              </div>
            </div>
          <?php endforeach; ?>

          <div style="display:flex;gap:8px;margin-top:14px">
            <button class="btn btn-outline btn-sm">Atualizar qtds</button>
            <a href="carrinho.php?acao=limpar" class="btn btn-sm"
               style="background:#f0f0f0;color:#888"
               onclick="return confirm('Limpar carrinho?')">Limpar tudo</a>
          </div>
        </form>
      </div>

      <!-- Resumo -->
      <div>
        <!-- Cupom -->
        <div class="card" style="margin-bottom:14px">
          <h2>🏷️ Cupom de desconto</h2>
          <?php if ($cupom): ?>
            <div class="alerta alerta-ok">
              ✔ Cupom <strong><?= $cupom["codigo"] ?></strong> aplicado — <?= $cupom["msg"] ?>
              (-<?= moeda($cupom["desconto"]) ?>)
            </div>
            <form method="POST" action="carrinho.php">
              <input type="hidden" name="acao" value="cupom">
              <input type="hidden" name="cupom" value="">
              <button class="btn btn-sm" style="background:#f0f0f0;color:#888">Remover cupom</button>
            </form>
          <?php else: ?>
            <?php if ($cupom_erro): ?>
              <div class="alerta alerta-err"><?= $cupom_erro ?></div>
            <?php endif; ?>
            <form method="POST" action="carrinho.php" style="display:flex;gap:8px">
              <input type="hidden" name="acao" value="cupom">
              <input type="text" name="cupom" placeholder="Digite o cupom" style="flex:1;padding:8px 12px;border:1px solid #ddd;border-radius:6px">
              <button class="btn btn-secondary btn-sm">Aplicar</button>
            </form>
            <p style="font-size:11px;color:#aaa;margin-top:8px">
              Experimente: BEMVINDO10 · TECHSHOP20 · FRETE50 · BLACKFRIDAY
            </p>
          <?php endif; ?>
        </div>

        <!-- Totais -->
        <div class="card">
          <h2>Resumo do pedido</h2>

          <div class="carr-total-line">
            <span>Subtotal</span><span><?= moeda($subtotal) ?></span>
          </div>
          <?php if ($desconto > 0): ?>
          <div class="carr-total-line" style="color:#2a9d8f">
            <span>Desconto (<?= $cupom["codigo"] ?>)</span>
            <span>-<?= moeda($desconto) ?></span>
          </div>
          <?php endif; ?>
          <div class="carr-total-line">
            <span>Frete</span>
            <span><?= $frete===0 ? '<span style="color:#2a9d8f">Grátis</span>' : moeda($frete) ?></span>
          </div>
          <div class="carr-total-line bold">
            <span>Total</span><span><?= moeda($total) ?></span>
          </div>

          <?php if ($frete > 0): ?>
            <p style="font-size:12px;color:#888;margin-top:8px">
              Adicione mais <?= moeda(FRETE_GRATIS - $subtotal_desc) ?> para ganhar frete grátis
            </p>
          <?php endif; ?>

          <!-- Parcelamento do total -->
          <div style="margin:14px 0;border-top:1px solid #eee;padding-top:12px">
            <p style="font-size:12px;color:#888;margin-bottom:6px">💳 Melhor opção de parcelamento:</p>
            <p style="font-weight:bold">
              12x de <?= moeda(calcularParcela($total,12)) ?> <span style="font-weight:normal;font-size:12px;color:#888">c/ juros</span>
              &nbsp;ou&nbsp;
              3x de <?= moeda(calcularParcela($total,3)) ?> <span style="font-weight:normal;font-size:12px;color:#2a9d8f">sem juros</span>
            </p>
          </div>

          <form method="POST" action="carrinho.php">
            <input type="hidden" name="acao" value="finalizar">
            <button class="btn btn-primary btn-block" style="padding:13px;font-size:15px">
              Finalizar pedido →
            </button>
          </form>
        </div>
      </div>

    </div>
  <?php endif; ?>
</div>

<?php require_once "../includes/footer.php"; ?>
