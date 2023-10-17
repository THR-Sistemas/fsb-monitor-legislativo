<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato do site</title>
</head>
<body>
<p>
    Obrigado pelo seu contato, <?= e($nome) ?>. Responderemos em breve.
</p>
<p>
    <?= e($email) ?>
</p>
<p><i><?= nl2br(e($mensagem)) ?></i></p>
</body>
</html>
