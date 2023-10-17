<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="comissoes-futuras.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Despacho <?= $proposicao ?></div>
    </header>

    <input type="hidden" id="cod-proposicao" name="cod-proposicao" value="<?= $codProposicao ?>">

    <table>
        <tbody>
        <?php foreach ($comissoesFuturas as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>" class="<?= $c['classe'] ?>">
                <td>
                    <?= e($c['sigla'] . ' - ' . $c['nome']) ?>
                </td>
                <td class="acoes">
                    <button class="check <?= $c['classe'] ?>"></button>
                    <button class="arrow-up"></button>
                    <button class="arrow-down"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="comissoes-futuras.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>