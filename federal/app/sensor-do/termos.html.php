<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="termos.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Termos D.O.</div>
    </header>

    <form>
        <div class="campos">
            <div class="campo">
                <div class="rotulo">
                    <label for="termos">Um termo por linha. Podem ser compostos.</label>
                </div>
                <div class="controle">
                    <textarea name="termos" id="termos"><?= e($value) ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <button type="button" class="primario" id="b-salvar">Salvar</button>
        </div>
    </form>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="termos.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>