<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="share.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <p>
        <b>Title:</b>
        <?= $_GET['title'] ?? '' ?>
    </p>

    <p>
        <b>Text:</b>
        <?= $_GET['text'] ?? '' ?>
    </p>

    <p>
        <b>URL:</b>
        <?= $_GET['url'] ?? '' ?>
    </p>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="share.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>