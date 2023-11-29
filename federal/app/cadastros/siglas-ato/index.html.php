<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>

    <header>
        <button class="voltar"></button>
        <input type="search" id="search" placeholder="Pesquisar sigla de ato">
    </header>

    <div id="resultado"></div>

    <a href="sigla-ato.php" class="button novo"></a>

<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>