<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <form>

        <h1>Login</h1>

        <p>Ir para <?= Sistema::$nome ?></p>

        <div class="campos">
            <div class="campo">
                <div class="rotulo">
                    <label for="usuario">E-mail</label>
                </div>
                <div class="controle">
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="senha">Senha</label>
                </div>
                <div class="controle">
                    <input type="password" id="senha" name="senha" required>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <a class="button" href="../home.php" id="b-cancelar">Cancelar</a>
            <button class="primario" id="b-entrar">Entrar</button>
        </div>
    </form>

    <div class="botoes">
        <a class="button link" href="esqueci.php">Esqueci minha senha</a>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>