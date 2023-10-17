<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <div id="principal" class="tela show">
        <header>
            <button class="voltar"></button>
            <div class="banner">Sensor: mudanças nos últimos 7 dias</div>
        </header>
        <div id="resultado"></div>
    </div>

    <div id="dominio" class="tela">
        <header>
            <button class="voltar"></button>
            <div class="banner">Domínio</div>
        </header>
        <div class="resultado"></div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>