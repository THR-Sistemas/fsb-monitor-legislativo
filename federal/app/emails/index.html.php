<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <input type="search" id="search" placeholder="Pesquisar">
        <button class="renew"></button>
        <a class="button flat grupos" href="contatos.php">Contatos</a>
    </header>

    <div id="resultado"></div>

    <div id="email" class="tela">
        <header>
            <button class="voltar"></button>
            <div class="banner">E-mail</div>
        </header>
        <div class="email">
            <div class="assunto">
                <div class="texto"></div>
                <button class="send"></button>
            </div>
            <div class="envio"></div>
            <div class="para"></div>
            <div class="reenvios"></div>
            <iframe src=""></iframe>
        </div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>