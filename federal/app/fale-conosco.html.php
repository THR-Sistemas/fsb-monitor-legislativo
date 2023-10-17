<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = false ?>
<?php $template->grafismoLateral = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="fale-conosco.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div class="esteira"></div>
    <div id="conteudo">
        <div class="texto">
            <h1>Fale conosco</h1>
            <p>
                Vai ser o maior prazer conversar, apresentar mais detalhadamente nossos serviços e tirar todas as suas
                dúvidas.
            </p>
            <p>
                Você pode nos enviar uma mensagem preenchendo os campos a seguir,
                ou falar diretamente por WhatsApp
                ou por email, se preferir.
            </p>
            <div class="contatos">
                <p class="whatapp">
                    <a href="https://wa.me/552127439863">(21) 2743-9863</a>
                </p>
                <p class="email">
                    <a href="mailto:sac@monitorlegislativo.com.br ">sac@monitorlegislativo.com.br </a>
                </p>
            </div>
        </div>
        <div class="form">
            <form>
                <div>
                    <label for="nome" class="required">Nome</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                <div>
                    <label for="email" class="required">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div>
                    <label for="mensagem" class="required">Mensagem</label>
                    <textarea name="mensagem" id="mensagem" required></textarea>
                </div>
                <div class="botoes">
                    <button id="b-enviar">Enviar</button>
                </div>
            </form>
        </div>
    </div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="fale-conosco.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>