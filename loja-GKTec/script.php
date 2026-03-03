<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GK Tec — Relatório</title>
    <link rel="stylesheet" href="css/script.css">
    <link rel="icon" href="./img/logo.jpeg">
</head>
<body>
<div class="container">
    <div class="report-header">
        <div class="brand">GK<span>Tec</span></div>
        <div class="subtitle">Relatório de Ordem de Serviço</div>
    </div>
    <div class="divider"></div>

    <?php
    $aviso = isset($_POST["box"]) ? $_POST["box"] : "Não";
    ?>

    <div class="report-body">
        <div class="row"><span class="label">Nome</span><span class="value"><?php echo htmlspecialchars($_POST["nome"]); ?></span></div>
        <div class="row"><span class="label">E-mail</span><span class="value"><?php echo htmlspecialchars($_POST["email"]); ?></span></div>
        <div class="row"><span class="label">Defeito</span><span class="value"><?php echo htmlspecialchars($_POST["defeito"]); ?></span></div>
        <div class="row"><span class="label">Marca</span><span class="value"><?php echo htmlspecialchars($_POST["modelo"]); ?></span></div>
        <div class="row"><span class="label">Está ligando?</span><span class="value"><?php echo htmlspecialchars($_POST["liga"]); ?></span></div>
        <div class="row full"><span class="label">Descrição</span><span class="value"><?php echo nl2br(htmlspecialchars($_POST["desc"])); ?></span></div>
        <div class="row"><span class="label">Receber aviso</span><span class="value aviso-<?php echo $aviso == 'Sim' ? 'sim' : 'nao'; ?>"><?php echo $aviso; ?></span></div>
    </div>

    <a class="btn-back" href="index.php">← Nova ordem de serviço</a>
</div>
</body>
</html>