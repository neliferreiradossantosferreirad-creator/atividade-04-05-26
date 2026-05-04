<?php
session_start();
require_once "../config/dados.php";

$erros  = [];
$campos = ["nome"=>"","email"=>"","senha"=>"","confirma"=>""];
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $campos = [
        "nome"     => sanitizar($_POST["nome"]     ?? ""),
        "email"    => sanitizar($_POST["email"]    ?? ""),
        "senha"    => $_POST["senha"]    ?? "",
        "confirma" => $_POST["confirma"] ?? "",
    ];

    // Validações com funções da biblioteca padrão
    if (mb_strlen($campos["nome"]) < 3)
        $erros[] = "Nome deve ter ao menos 3 caracteres";

    if (!validarEmail($campos["email"]))
        $erros[] = "E-mail inválido";
    else {
        // Verifica duplicata
        foreach ($GLOBALS["usuarios"] as $u) {
            if ($u["email"]===$campos["email"]) {
                $erros[] = "E-mail já cadastrado"; break;
            }
        }
    }

    if (strlen($campos["senha"]) < 8)
        $erros[] = "Senha deve ter ao menos 8 caracteres";
    elseif (!preg_match('/[A-Z]/', $campos["senha"]))
        $erros[] = "Senha deve ter ao menos uma letra maiúscula";
    elseif (!preg_match('/[0-9]/', $campos["senha"]))
        $erros[] = "Senha deve ter ao menos um número";

    if ($campos["senha"] !== $campos["confirma"])
        $erros[] = "As senhas não coincidem";

    if (empty($erros)) {
        // Em produção, salvaria no banco de dados
        $novo = [
            "id"    => count($GLOBALS["usuarios"]) + 1,
            "nome"  => ucwords(mb_strtolower($campos["nome"])),
            "email" => $campos["email"],
            "senha" => password_hash($campos["senha"], PASSWORD_BCRYPT),
            "perfil"=> "cliente",
        ];
        $_SESSION["usuario"] = $novo;
        $sucesso = true;
    }
}

// Força de senha
function forcaSenha($senha) {
    $forca = 0;
    if (strlen($senha) >= 8)              $forca++;
    if (preg_match('/[A-Z]/',$senha))     $forca++;
    if (preg_match('/[0-9]/',$senha))     $forca++;
    if (preg_match('/[^a-zA-Z0-9]/',$senha)) $forca++;
    return $forca;
}

$titulo_pagina = "Cadastro — TechShop";
require_once "../includes/header.php";
?>

<div class="container">
  <div style="max-width:460px;margin:40px auto">
    <div class="card">
      <h2 style="text-align:center;font-size:20px;margin-bottom:20px">📝 Criar conta</h2>

      <?php if ($sucesso): ?>
        <div class="alerta alerta-ok">
          ✔ Conta criada com sucesso! Bem-vindo, <?= $_SESSION["usuario"]["nome"] ?>!
        </div>
        <div style="text-align:center;margin-top:16px">
          <a href="../index.php" class="btn btn-primary">Ir para a loja →</a>
        </div>

      <?php else: ?>

        <?php if ($erros): ?>
          <div class="alerta alerta-err">
            <?php foreach ($erros as $e): ?><div>✘ <?= $e ?></div><?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label>Nome completo</label>
            <input type="text" name="nome" value="<?= $campos['nome'] ?>" placeholder="João Silva">
          </div>
          <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= $campos['email'] ?>" placeholder="seu@email.com">
          </div>
          <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" id="senha" placeholder="Mín. 8 chars, 1 maiúscula, 1 número"
                   oninput="atualizarForca(this.value)">
            <div id="forca-bar" style="height:4px;background:#eee;border-radius:2px;margin-top:6px">
              <div id="forca-fill" style="height:100%;border-radius:2px;width:0;transition:width .3s,background .3s"></div>
            </div>
            <div id="forca-label" style="font-size:11px;color:#aaa;margin-top:3px"></div>
          </div>
          <div class="form-group">
            <label>Confirmar senha</label>
            <input type="password" name="confirma" placeholder="Repita a senha">
          </div>

          <button class="btn btn-primary btn-block" style="padding:12px;font-size:15px">Criar conta</button>
        </form>

        <p style="text-align:center;font-size:13px;margin-top:16px">
          Já tem conta? <a href="login.php">Entrar</a>
        </p>

      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function atualizarForca(senha) {
    let forca = 0;
    if (senha.length >= 8)           forca++;
    if (/[A-Z]/.test(senha))         forca++;
    if (/[0-9]/.test(senha))         forca++;
    if (/[^a-zA-Z0-9]/.test(senha))  forca++;
    const cores  = ["#e63946","#f4a261","#f4d03f","#2a9d8f"];
    const labels = ["Fraca","Razoável","Boa","Forte"];
    const fill   = document.getElementById("forca-fill");
    const label  = document.getElementById("forca-label");
    fill.style.width      = (forca * 25) + "%";
    fill.style.background = cores[forca-1] || "#eee";
    label.textContent     = senha.length > 0 ? "Senha: " + (labels[forca-1]||"") : "";
}
</script>

<?php require_once "../includes/footer.php"; ?>
