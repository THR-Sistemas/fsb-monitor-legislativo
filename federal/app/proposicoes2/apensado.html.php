<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="apensado.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <input type="search" placeholder="Pesquisar proposição para apensar">
    </header>

    <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">

    <div id="resultado"></div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="apensado.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>