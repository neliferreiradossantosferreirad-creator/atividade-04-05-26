<?php
session_start();
require_once "../config/dados.php";

// Já logado? Redireciona
if (isset($_SESSION["usuario"])) {
    header("Location: ../index.php"); exit;
}

$erros  = [];
$campos = ["email"=>"","senha"=>""];
$redirect = sanitizar($_GET["redirect"] ?? "../index.php");

if ($_SERVER["REQUEST_METHOD"]==="POST") {

    $email = sanitizar($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $campos["email"] = $email;

    // Validações
    if (empty($email))              $erros[] = "E-mail é obrigatório";
    elseif (!validarEmail($email))  $erros[] = "E-mail inválido";
    if (empty($senha))              $erros[] = "Senha é obrigatória";

    if (empty($erros)) {
        // Buscar usuário
        $encontrado = null;
        foreach ($GLOBALS["usuarios"] as $u) {
            if ($u["email"]===$email && password_verify($senha,$u["senha"])) {
                $encontrado = $u;
                break;
            }
        }

        if ($encontrado) {
            $_SESSION["usuario"] = $encontrado;
            $_SESSION["msg"]     = ["tipo"=>"ok","texto"=>"Bem-vindo, {$encontrado['nome']}!"];
            header("Location: $redirect"); exit;
        } else {
            $erros[] = "E-mail ou senha incorretos";
        }
    }
}

$titulo_pagina = "Login — TechShop";
require_once "../includes/header.php";
?>

<div class="container">
  <div style="max-width:420px;margin:40px auto">
    <div class="card">
      <h2 style="text-align:center;font-size:20px;margin-bottom:20px">🔐 Entrar na conta</h2>

      <?php if ($erros): ?>
        <div class="alerta alerta-err">
          <?php foreach ($erros as $e): ?><div>✘ <?= $e ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>E-mail</label>
          <input type="email" name="email" value="<?= $campos['email'] ?>" placeholder="seu@email.com" autofocus>
        </div>
        <div class="form-group">
          <label>Senha</label>
          <input type="password" name="senha" placeholder="••••••••">
        </div>
        <button class="btn btn-primary btn-block" style="padding:12px;font-size:15px">Entrar</button>
      </form>

      <div style="margin-top:20px;padding:14px;background:#f8f8f8;border-radius:8px;font-size:12px;color:#888">
        <strong>Credenciais de teste:</strong><br>
        👤 Admin: <code>admin@techshop.com</code> / <code>Admin@2026</code><br>
        👤 Cliente: <code>joao@email.com</code> / <code>User@2026</code>
      </div>

      <p style="text-align:center;font-size:13px;margin-top:16px">
        Não tem conta? <a href="cadastro.php">Cadastre-se</a>
      </p>
    </div>
  </div>
</div>

<?php require_once "../includes/footer.php"; ?>
