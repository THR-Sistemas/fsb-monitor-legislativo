<?php use modelo\Usuario; ?>

<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="../../core/templates/gaidodev/css/botoes-opcao.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Relatórios</div>
    </header>
    <div class="botoes">
        <a class="button new-feature" href="../relatorios/quantitativos/index.php">Quantitativos</a>
    </div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>