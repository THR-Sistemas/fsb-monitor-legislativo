<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="pesquisa.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Resultado da pesquisa</div>
    </header>

    <div id="resultado">
        <table class="cards mob">
            <tbody>
            <?php foreach ($cruzamentos as $c): ?>
                <tr>
                    <td><?= substr($c['data'], 0, 10) ?></td>
                    <td class="termos">
                        <?php foreach ($c['encontrados'] as $e): ?>
                            <span><?= e($e) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td class="acoes">
                        <a href="<?= $c['link'] ?>" target="_blank" class="button open-in-new"></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="pesquisa.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>