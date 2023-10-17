<?php
use modelo\Usuario;

/** @var Usuario $usuario */
?>

<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="conta-usuario.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <form>
        <h1>Dados da conta de usuário</h1>
        <div class="campos">
            <div class="campo">
                <div class="rotulo"><label>Nome</label></div>
                <div class="controle">
                    <?= e($usuario->getNome()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>E-mail</label></div>
                <div class="controle">
                    <?= e($usuario->getEmail()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>Usuário</label></div>
                <div class="controle">
                    <?= e($usuario->getUsuario()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>Conta</label></div>
                <div class="controle">
                    <?= e($usuario->getConta()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>Perfil</label></div>
                <div class="controle">
                    <?= Usuario::perfil($usuario->getPerfil()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>Status</label></div>
                <div class="controle">
                    <?= Usuario::status($usuario->getStatus()) ?>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <a href="alterar-senha.php" class="button">Alterar senha</a>
        </div>
    </form>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="conta-usuario.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>