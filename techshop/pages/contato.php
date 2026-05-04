<?php
session_start();
require_once "../config/dados.php";
$titulo_pagina = "Contato — TechShop";

$erros  = [];
$campos = ["nome"=>"","email"=>"","assunto"=>"","mensagem"=>""];
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $campos = [
        "nome"     => sanitizar($_POST["nome"]     ?? ""),
        "email"    => sanitizar($_POST["email"]    ?? ""),
        "assunto"  => sanitizar($_POST["assunto"]  ?? ""),
        "mensagem" => sanitizar($_POST["mensagem"] ?? ""),
    ];

    if (mb_strlen($campos["nome"]) < 2)       $erros[] = "Nome inválido";
    if (!validarEmail($campos["email"]))       $erros[] = "E-mail inválido";
    if (empty($campos["assunto"]))             $erros[] = "Selecione um assunto";
    if (mb_strlen($campos["mensagem"]) < 20)   $erros[] = "Mensagem deve ter ao menos 20 caracteres";

    if (empty($erros)) {
        // Em produção: enviar e-mail com mail() ou PHPMailer
        // Aqui simulamos o log
        $log = sprintf("[%s] Contato de %s <%s> — %s\n",
            date("d/m/Y H:i:s"),
            $campos["nome"],
            $campos["email"],
            $campos["assunto"]
        );
        file_put_contents(__DIR__ . "/../contato_log.txt", $log, FILE_APPEND);
        $sucesso = true;
        $campos  = ["nome"=>"","email"=>"","assunto"=>"","mensagem"=>""];
    }
}

require_once "../includes/header.php";
?>

<div class="container">
  <div style="max-width:580px;margin:0 auto">
    <h1 style="margin-bottom:20px;font-size:20px">📬 Fale conosco</h1>

    <div class="card">
      <?php if ($sucesso): ?>
        <div class="alerta alerta-ok">
          ✔ Mensagem enviada! Entraremos em contato em até 24 horas.
        </div>
      <?php endif; ?>

      <?php if ($erros): ?>
        <div class="alerta alerta-err">
          <?php foreach ($erros as $e): ?><div>✘ <?= $e ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="grid-2">
          <div class="form-group">
            <label>Nome</label>
            <input type="text" name="nome" value="<?= $campos['nome'] ?>" placeholder="Seu nome">
          </div>
          <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= $campos['email'] ?>" placeholder="seu@email.com">
          </div>
        </div>
        <div class="form-group">
          <label>Assunto</label>
          <select name="assunto">
            <option value="">Selecione...</option>
            <option value="Dúvida sobre produto"   <?= $campos['assunto']==='Dúvida sobre produto'  ?'selected':''?>>Dúvida sobre produto</option>
            <option value="Problema no pedido"     <?= $campos['assunto']==='Problema no pedido'    ?'selected':''?>>Problema no pedido</option>
            <option value="Troca ou devolução"     <?= $campos['assunto']==='Troca ou devolução'    ?'selected':''?>>Troca ou devolução</option>
            <option value="Sugestão"               <?= $campos['assunto']==='Sugestão'              ?'selected':''?>>Sugestão</option>
            <option value="Outro"                  <?= $campos['assunto']==='Outro'                 ?'selected':''?>>Outro</option>
          </select>
        </div>
        <div class="form-group">
          <label>Mensagem <span style="color:#aaa;font-weight:normal">(mín. 20 caracteres)</span></label>
          <textarea name="mensagem" placeholder="Descreva sua dúvida ou problema..."><?= $campos['mensagem'] ?></textarea>
          <div style="font-size:11px;color:#aaa;margin-top:3px" id="cont">0 caracteres</div>
        </div>
        <button class="btn btn-primary" style="padding:11px 28px">Enviar mensagem</button>
      </form>
    </div>

    <div class="card" style="margin-top:14px">
      <h2>Informações de contato</h2>
      <p style="font-size:14px;line-height:1.8;color:#555">
        📧 suporte@techshop.com<br>
        📞 (65) 3000-0000<br>
        ⏰ Seg–Sex das 9h às 18h<br>
        🏠 Cuiabá, MT
      </p>
    </div>
  </div>
</div>

<script>
const ta = document.querySelector('textarea[name="mensagem"]');
const ct = document.getElementById('cont');
if (ta) ta.addEventListener('input', ()=> ct.textContent = ta.value.length + ' caracteres');
</script>

<?php require_once "../includes/footer.php"; ?>
