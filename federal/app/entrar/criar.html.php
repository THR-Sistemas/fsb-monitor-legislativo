<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="criar.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <form>
        <div id="passo1">
            <h1>Criar a sua conta</h1>

            <div class="campos">
                <div class="campo">
                    <div class="rotulo">
                        <label for="email">E-mail</label>
                    </div>
                    <div class="controle">
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="mensagem"></div>
                </div>
                <div class="campo">
                    <div class="rotulo">
                        <label for="nome">Nome completo</label>
                    </div>
                    <div class="controle">
                        <input type="text" id="nome" name="nome" required>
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
                <button class="primario">Registre-se</button>
            </div>
        </div>
        <div id="passo2" class="oculto">
            <h1>Cheque seu e-mail para concluir o registro</h1>
            <p>
                Enviamos um link de registro para você em
            </p>
            <p id="p-email">luisfernandogaido@yahoo.com.br</p>
            <img src="concluir-registro.svg">
        </div>
    </form>

    <div class="botoes">
        <a class="button link" href="index.php">Já tem conta? Entrar</a>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="criar.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>