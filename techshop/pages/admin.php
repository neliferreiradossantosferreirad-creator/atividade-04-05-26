<?php
session_start();
require_once "../config/dados.php";

// Proteção: apenas admins
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["perfil"] !== "admin") {
    $_SESSION["msg"] = ["tipo"=>"err","texto"=>"Acesso restrito a administradores."];
    header("Location: login.php"); exit;
}

$titulo_pagina = "Admin — TechShop";
require_once "../includes/header.php";

$produtos = $GLOBALS["produtos"];
$disponiveis  = array_filter($produtos, fn($p)=>$p["estoque"]>0);
$sem_estoque  = array_filter($produtos, fn($p)=>$p["estoque"]===0);
$por_cat      = array_count_values(array_column($produtos,"categoria"));
arsort($por_cat);
$precos       = array_column($produtos,"preco");
$preco_medio  = round(array_sum($precos)/count($precos),2);

$top = $produtos;
usort($top, fn($a,$b)=>$b["avaliacao"]<=>$a["avaliacao"]);
?>

<div class="container">
  <h1 style="margin-bottom:4px;font-size:20px">⚙️ Painel Administrativo</h1>
  <p style="color:#888;font-size:13px;margin-bottom:22px">
    Logado como <strong><?= $_SESSION["usuario"]["nome"] ?></strong>
    · <?= date("d/m/Y H:i") ?>
  </p>

  <!-- KPIs -->
  <div class="grid-4" style="margin-bottom:22px">
    <?php
    $kpis = [
      ["📦", count($produtos),      "Produtos",       ""],
      ["✅", count($disponiveis),   "Disponíveis",    "#2a9d8f"],
      ["❌", count($sem_estoque),   "Sem estoque",    "#e63946"],
      ["💰", moeda($preco_medio),   "Preço médio",    ""],
    ];
    foreach ($kpis as $k):
    ?>
      <div class="card" style="text-align:center">
        <div style="font-size:26px"><?= $k[0] ?></div>
        <div style="font-size:22px;font-weight:bold;color:<?= $k[3]?:("#e63946") ?>;margin:4px 0"><?= $k[1] ?></div>
        <div style="font-size:12px;color:#aaa"><?= $k[2] ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="grid-2">

    <!-- Tabela de produtos -->
    <div class="card">
      <h2>Todos os produtos</h2>
      <table>
        <tr><th>Produto</th><th>Preço</th><th>Estoque</th><th>Aval.</th></tr>
        <?php foreach ($produtos as $p): ?>
          <tr>
            <td>
              <img src="<?= str_starts_with($p["img"],"http") ? $p["img"] : ("../".$p["img"]) ?>"
                   alt="<?= $p['nome'] ?>"
                   style="width:36px;height:36px;object-fit:contain;border-radius:4px;background:#f8f8f8;vertical-align:middle;margin-right:6px"
                   onerror="this.style.display='none'">
              <?= $p["nome"] ?><br>
              <span style="font-size:11px;color:#aaa"><?= $p["categoria"] ?></span>
            </td>
            <td><?= moeda($p["preco"]) ?></td>
            <td>
              <?php if ($p["estoque"]===0): ?>
                <?= badge("Esgotado","red") ?>
              <?php elseif ($p["estoque"]<=3): ?>
                <?= badge($p["estoque"]." un","orange") ?>
              <?php else: ?>
                <?= badge($p["estoque"]." un","green") ?>
              <?php endif; ?>
            </td>
            <td style="color:#f4a261"><?= $p["avaliacao"] ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <div>
      <!-- Por categoria -->
      <div class="card" style="margin-bottom:14px">
        <h2>Por categoria</h2>
        <?php foreach ($por_cat as $cat => $qtd): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #f5f5f5;font-size:13px">
            <span><?= $cat ?></span>
            <span>
              <strong><?= $qtd ?></strong>
              <span style="color:#aaa;font-size:11px"> · <?= round($qtd/count($produtos)*100) ?>%</span>
            </span>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Top avaliados -->
      <div class="card">
        <h2>Top avaliados</h2>
        <?php foreach (array_slice($top,0,5) as $i=>$p): ?>
          <div style="display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid #f5f5f5">
            <img src="<?= str_starts_with($p["img"],"http") ? $p["img"] : ("../".$p["img"]) ?>"
                 alt="<?= $p['nome'] ?>"
                 style="width:28px;height:28px;object-fit:contain;border-radius:4px;background:#f8f8f8"
                 onerror="this.style.display='none'">
            <div style="flex:1;font-size:13px"><?= $p["nome"] ?></div>
            <span style="color:#f4a261;font-size:13px"><?= stars($p["avaliacao"]) ?> <?= $p["avaliacao"] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <!-- Usuários -->
  <div class="card" style="margin-top:16px">
    <h2>Usuários cadastrados</h2>
    <table>
      <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Senha (hash)</th></tr>
      <?php foreach ($GLOBALS["usuarios"] as $u): ?>
        <tr>
          <td><?= str_pad($u["id"],3,"0",STR_PAD_LEFT) ?></td>
          <td><?= ucwords($u["nome"]) ?></td>
          <td><?= $u["email"] ?></td>
          <td><?= badge($u["perfil"], $u["perfil"]==="admin"?"blue":"gray") ?></td>
          <td style="font-family:monospace;font-size:11px;color:#aaa"><?= substr($u["senha"],0,30) ?>...</td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- Cupons -->
  <div class="card" style="margin-top:16px">
    <h2>Cupons ativos</h2>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <?php foreach ($GLOBALS["cupons"] as $cod=>$c): ?>
        <div style="border:2px dashed #e63946;border-radius:8px;padding:10px 18px;min-width:170px">
          <div style="font-family:monospace;font-size:16px;font-weight:bold;color:#e63946"><?= $cod ?></div>
          <div style="font-size:12px;color:#888;margin-top:2px"><?= $c["descricao"] ?></div>
          <div style="margin-top:6px"><?= badge($c["tipo"],"blue") ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<?php require_once "../includes/footer.php"; ?>
