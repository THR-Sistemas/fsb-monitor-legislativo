<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="contato.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Novo contato</div>
    </header>

    <form>
        <input type="hidden" id="cod-cliente" name="cod-cliente" value="<?= $_GET['cod-cliente'] ?>">
        <div class="campos">
            <div class="campo">
                <div class="controle">
                    <textarea name="emails"
                              id="emails"
                              required
                              placeholder="Cole a lista de emails, um por linha"></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <button class="primario">Salvar</button>
        </div>
    </form>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="contato.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>