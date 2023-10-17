<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="../../core/templates/gaidodev/css/botoes-opcao.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>

    <header>
        <button class="voltar"></button>
        <span class="banner">Cadastros</span>
    </header>

    <div class="botoes">
        <a class="button" href="tipos-movimento/index.php">Tipos de movimento</a>
        <a class="button" href="comissoes/index.php">Comissões</a>
        <a class="button" href="autores/index.php">Autores</a>
        <a class="button" href="assuntos/index.php">Assuntos</a>
        <a class="button" href="segmentos/index.php">Segmentos</a>
        <a class="button" href="tipos/index.php">Tipos</a>
        <a class="button" href="tipos-ato/index.php">Tipos de ato</a>
        <a class="button" href="siglas-ato/index.php">Siglas de ato</a>
        <a class="button" href="setores/index.php">Setores</a>
    </div>
<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>