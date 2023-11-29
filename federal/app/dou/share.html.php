<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="share.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <div class="banner">Resumo Diário Oficial <?= $dia ?></div>
    </header>

    <div id="artigos">
        <?php foreach ($cruz['res'] as $art): ?>
            <?php if ($art['incluido']): ?>
                <div class="artigo">
                    <div class="termos">
                        <?php foreach ($art['termos'] as $t): ?>
                            <div class="termo"><?= e($t) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="hierarquia"><?= $art['hierarquia_h'] ?></div>
                    <div class="titulo"><?= e($art['titulo']) ?></div>
                    <div class="resumo"><?= e($art['resumo']) ?></div>
                    <div class="acoes">
                        <a class="button open-in-new" target="_blank" href="<?= $art['link'] ?>"></a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="share.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>