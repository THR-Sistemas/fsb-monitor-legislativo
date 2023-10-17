<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="proposicao.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner"><?= $titulo ?></div>
    </header>

    <form>
        <input type="hidden" id="id" name="id" value="<?= e($id) ?>">
        <div class="campos">
            <div class="campo">
                <div class="rotulo">
                    <label for="tipo">Tipo</label>
                </div>
                <div class="controle">
                    <input type="text" id="tipo" name="tipo" required value="<?= e($tipo) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="numero">Número</label>
                </div>
                <div class="controle">
                    <input type="text" id="numero" name="numero" required value="<?= e($numero) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="ano">Ano</label>
                </div>
                <div class="controle">
                    <input type="text" id="ano" name="ano" required value="<?= e($ano) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="abrangencia">Abrangência</label>
                </div>
                <div class="controle">
                    <input type="text" id="abrangencia" name="abrangencia" required value="<?= e($abrangencia) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="link">Link</label>
                </div>
                <div class="controle">
                    <input type="text" id="link" name="link" required value="<?= e($link) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-prioridade">
                <div class="rotulo">
                    <label for="prioridade">Prioridade</label>
                </div>
                <div class="controle">
                    <div class="stars">
                        <button class="star" data-prioridade="1"></button>
                        <button class="star" data-prioridade="2"></button>
                        <button class="star" data-prioridade="3"></button>
                    </div>
                    <input type="hidden" id="prioridade" name="prioridade" required value="<?= e($prioridade) ?>">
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
    <script type="module" src="proposicao.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>