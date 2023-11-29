<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Sensor D.O.</div>
        <a href="termos.php" class="button flat">Termos</a>
    </header>
    <div id="resultado">
        <table class="cards mob">
            <tbody></tbody>
        </table>
    </div>

    <a href="#nova" class="button novo"></a>

    <div id="form">
        <header>
            <button class="voltar"></button>
            <div class="banner">Criar pesquisa</div>
        </header>
        <form>
            <div class="campos">
                <div class="campo data">
                    <div class="rotulo">
                        <label for="ini">Data inicial</label>
                    </div>
                    <div class="controle">
                        <input type="date" id="ini" name="ini" value="<?= $hoje ?>" required>
                    </div>
                    <div class="mensagem"></div>
                </div>
                <div class="campo data">
                    <div class="rotulo">
                        <label for="fim">Data final</label>
                    </div>
                    <div class="controle">
                        <input type="date" id="fim" name="fim" value="<?= $hoje ?>" required>
                    </div>
                    <div class="mensagem"></div>
                </div>
                <div class="campo">
                    <div class="rotulo">
                        <label for="termos">Um termo por linha. Podem ser compostos.</label>
                    </div>
                    <div class="controle">
                        <textarea name="termos" id="termos" required></textarea>
                    </div>
                    <div class="mensagem"></div>
                </div>
            </div>
            <div class="botoes">
                <button type="button" class="primario" id="b-salvar">Criar</button>
            </div>
        </form>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>