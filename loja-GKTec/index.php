<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GK Tec — Ordem de Serviço</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="icon" href="./img/logo.jpeg">
</head>
<body>
<div class="container">
    <div class="form-header">
        <div class="brand">GK<span>Tec</span></div>
        <div class="subtitle">Assistência Técnica · Ordem de Serviço</div>
    </div>
    <div class="divider"></div>
    <form action="script.php" method="POST">

        <div class="field">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Seu nome completo">
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="text" id="email" name="email" placeholder="seu@email.com">
        </div>
        <div class="field">
            <label for="defeito">Defeito relatado</label>
            <input type="text" id="defeito" name="defeito" placeholder="Ex: tela quebrada, não carrega...">
        </div>
        <div class="field">
            <label for="modelo">Marca do aparelho</label>
            <select id="modelo" name="modelo">
                <option value="" disabled selected>Selecione a marca</option>
                <option value="Apple">Apple</option>
                <option value="Samsung">Samsung</option>
                <option value="Motorola">Motorola</option>
                <option value="Xiaomi">Xiaomi</option>
                <option value="Nokia">Nokia</option>
                <option value="Realme">Realme</option>
                <option value="Asus">Asus</option>
                <option value="Google">Google</option>
                <option value="Oppo">Oppo</option>
                <option value="LG">LG</option>
            </select>
        </div>
        <div class="field">
            <label>O aparelho está ligando?</label>
            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="liga" value="Sim">
                    <span class="dot"></span> Sim
                </label>
                <label class="radio-option">
                    <input type="radio" name="liga" value="Não">
                    <span class="dot"></span> Não
                </label>
            </div>
        </div>
        <div class="field">
            <label for="desc">Descrição do problema</label>
            <textarea id="desc" name="desc" placeholder="Descreva com detalhes o que está acontecendo..."></textarea>
        </div>
        <div class="field">
            <label class="checkbox-option">
                <input type="checkbox" name="box" value="Sim">
                Receber aviso quando o serviço estiver pronto
            </label>
        </div>
        <button type="submit">Enviar ordem de serviço →</button>

    </form>
</div>
</body>
</html>