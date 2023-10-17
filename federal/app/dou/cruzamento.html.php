<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="cruzamento.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner"><?= e($titulo) ?></div>
        <a class="button share" href="share.php?h=<?= $cruz['hash'] ?>" target="_blank"></a>
    </header>

    <input type="hidden" id="idc" value="<?= e($idc) ?>">

    <div id="termos" class="checks">
        <label id="l-marcados">
            <input type="checkbox" id="marcados" value="1">
            Marcados
        </label>
        <label id="l-usar-termos">
            <input type="checkbox" id="usar-termos" value="1" checked>
            Usar termos
        </label>
        <span class="sep">|</span>
        <?php foreach ($cruz['termos'] as $termo): ?>
            <label>
                <input type="checkbox" value="<?= e($termo) ?>">
                <?= e($termo) ?>
            </label>
        <?php endforeach; ?>
    </div>

    <p class="count"></p>

    <div id="artigos">
        <?php foreach ($cruz['res'] as $art): ?>
            <div class="artigo" data-id="<?= $art['id'] ?>" data-incluido="<?= $art['incluido'] ?>">
                <div class="termos">
                    <?php foreach ($art['termos'] as $t): ?>
                        <div class="termo" data-termo="<?= $t ?>"><?= e($t) ?></div>
                    <?php endforeach; ?>
                </div>
                <div class="hierarquia"><?= $art['hierarquia_h'] ?></div>
                <div class="titulo"><?= e($art['titulo']) ?></div>
                <div class="resumo"><?= e($art['resumo']) ?></div>
                <div class="acoes">
                    <a class="button open-in-new" target="_blank" href="<?= $art['link'] ?>"></a>
                    <button class="check"></button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="cruzamento.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>