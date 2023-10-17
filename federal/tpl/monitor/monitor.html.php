<?php /* @var $this \tpl\Monitor */ ?>
<?php /* @var $strClassesMain string */ ?>
<?php /* @var $strClassesBody string */ ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="icon" type="image/png" href="<?= SITE ?>tpl/monitor/img/favicon.png">
    <title><?= $this->getTitulo() ?></title>
    <link rel="stylesheet" href="<?= SITE ?>tpl/monitor/css/monitor.css">
    <?= $this->css ?>
</head>
<body class="<?= $strClassesBody ?>">
<header>
    <div id="header" class="largura-maxima">
        <a href="<?= SITE ?>app/home.php" id="logo"></a>
        <a href="<?= SITE ?>app/home.php">Home</a>
        <a href="<?= SITE ?>app/noticias.php" class="desk">Notícias</a>
        <a href="<?= SITE ?>app/quem-somos.php" class="desk">Quem somos</a>
        <a href="<?= SITE ?>app/o-que-fazemos.php" class="desk">O que fazemos</a>
        <a href="<?= SITE ?>app/nossos-produtos.php" class="desk">Nossos produtos</a>
        <a href="<?= SITE ?>app/como-contratar.php" class="desk">Como contratar</a>
        <a href="<?= SITE ?>app/fale-conosco.php" class="desk">Fale conosco</a>
        <?php if(Aut::logado()): ?>
            <a href="<?= SITE ?>app/index.php" class="login">Admin</a>
        <?php else: ?>
            <a href="<?= SITE ?>app/entrar/index.php" class="login">Login</a>
        <?php endif; ?>

        <button id="sandwich"></button>
    </div>
</header>
<section id="menu-mob">
    <a href="<?= SITE ?>app/home.php">Home</a>
    <a href="<?= SITE ?>app/noticias.php">Notícias</a>
    <a href="<?= SITE ?>app/quem-somos.php">Quem somos</a>
    <a href="<?= SITE ?>app/o-que-fazemos.php">O que fazemos</a>
    <a href="<?= SITE ?>app/nossos-produtos.php">Nossos produtos</a>
    <a href="<?= SITE ?>app/como-contratar.php">Como contratar</a>
    <a href="<?= SITE ?>app/fale-conosco.php">Fale conosco</a>
    <a href="<?= SITE ?>app/entrar/index.php" class="login">Login</a>
</section>
<main class="<?= $strClassesMain ?>">
    <?= $this->main ?>
</main>
<footer>

</footer>
<div id="grafismo-lateral"></div>
<div id="alerta">
    <div class="msg"></div>
    <div class="act"></div>
</div>
<div id="loading"></div>
<script>
  var SITE = '<?= SITE ?>';
  var PERFIL = '<?= Aut::nomePerfil() ?>';
  var APP = '<?= APP ?>';
</script>
<script type="module" src="<?= SITE ?>tpl/monitor/js/monitor.js"></script>
<?= $this->js ?>
<!--Executado em <?= number_format(deltaT(), 6, ',', '') ?> segundos-->
</body>
</html>
