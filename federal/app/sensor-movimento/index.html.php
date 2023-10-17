<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Sensor de movimento</div>
        <a class="button flat" href="../proposicoes/index.php">Proposições</a>
    </header>

    <div id="resultado"></div>

    <div id="m-clean" class="modal" data-esc>
        <section>
            <p>
                Confirma reboot de todos os links de <span id="sp-host">mail.camara.rj.gov.br</span>?
            </p>
            <div class="botoes">
                <button class="perigo" id="b-reboot">Sim, reboot!</button>
                <button id="b-cancelar">Cancelar</button>
            </div>
        </section>
    </div>


<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>