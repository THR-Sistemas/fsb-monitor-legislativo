<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <input type="search" placeholder="Pesquisar proposições">
        <a href="incorporar/index.php" class="button flat">Incorporar</a>
        <a href="tudo.xlsx.php" target="_blank" class="button excel" title="Todas as proposições"></a>
    </header>

    <a href="capa.php" class="button novo"></a>

    <div id="resultado"></div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>