<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <h1><?= Sistema::$nome ?> <?= Sistema::$versao ?></h1>

    <p>
        Desenvolvido por <a href="https://gaido.dev/app/sobre/gaido.php" target="_blank">Luís Fernando Gaido</a>
    </p>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>