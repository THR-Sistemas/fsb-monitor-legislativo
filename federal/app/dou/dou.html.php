<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="dou.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner"><?= e($titulo) ?></div>
    </header>

    <div class="botoes">
        <a href="https://www.in.gov.br/leiturajornal?data=<?= $dataInversa ?>&secao=<?= $secao ?>"
           target="_blank"
           class="button">
            Visualizar íntegra
        </a>
    </div>

    <h2>Cruzamentos criados</h2>

    <div id="resultado"></div>

    <a href="#novo" class="button novo"></a>

    <div class="tela" id="t-novo">
        <header>
            <button class="voltar"></button>
            <div class="banner"><?= e($titulo) ?> / Novo cruzamento</div>
        </header>

        <form>
            <input type="hidden" id="data" name="data" value="<?= e($data) ?>">
            <input type="hidden" id="secao" name="secao" value="<?= e($secao) ?>">
            <div class="campos">
                <div class="campo">
                    <div class="rotulo">
                        <label for="termos">Termos</label>
                    </div>
                    <div class="controle">
                        <textarea name="termos" id="termos"><?= $termos ?></textarea>
                    </div>
                    <div class="mensagem"></div>
                </div>
            </div>
            <div class="botoes">
                <button type="button" class="primario" id="b-cria">Criar</button>
            </div>
        </form>

    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="dou.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>