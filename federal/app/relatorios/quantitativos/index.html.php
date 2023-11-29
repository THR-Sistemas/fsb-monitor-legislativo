<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Quantitativos</div>
        <button id="b-intervalo" class="flat"></button>
        <input type="hidden" id="intervalo" value="15d">
        <a class="button download hidden" target="_blank"></a>
    </header>

    <div id="resultado"></div>

    <div id="drill">
        <table class="cards mob">
            <tbody></tbody>
        </table>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script>
      const admin = <?= $admin ? 'true' : 'false' ?>;
    </script>
    <script type="module" src="index.js?v=20230224"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>