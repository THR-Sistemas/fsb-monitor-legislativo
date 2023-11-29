<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="palavras-chaves.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Palavras-chaves</div>
    </header>

    <table>
        <tbody>
        <?php foreach ($clientes as $cliente): ?>
            <tr data-cliente="<?= e($cliente['cliente']) ?>" data-termos="<?= e($cliente['termos']) ?>">
                <td><?= e($cliente['cliente']) ?></td>
                <td class="acoes">
                    <button class="edit"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div id="termos-cliente" class="tela">
        <header>
            <button class="voltar"></button>
            <div class="banner"></div>
        </header>
        <textarea placeholder="Informe um termo por linha"></textarea>
    </div>


<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="palavras-chaves.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>