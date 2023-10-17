<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="alterar-senha.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <header>
        <a href="conta-usuario.php" class="button voltar"></a>
        Alterar senha
    </header>

    <form>
        <h1>Alterar senha de <?= Aut::usuario()->getUsuario() ?></h1>
        <div class="campos">
            <div class="campo">
                <div class="rotulo"><label for="old">Senha atual*</label></div>
                <div class="controle">
                    <input type="password" id="old" name="old" required>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="senha">Nova senha*</label></div>
                <div class="controle">
                    <input type="password" id="senha" name="senha" required>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="senha2">Repetir nova senha*</label></div>
                <div class="controle">
                    <input type="password" id="senha2" name="senha2" required>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <a href="conta-usuario.php" class="button link">Cancelar</a>
            <button class="primario" id="b-alterar">Alterar</button>
        </div>
    </form>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="alterar-senha.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>