<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="contatos-cliente.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Contatos <?= e($nome) ?></div>
    </header>

    <table>
        <tbody>
        <?php foreach ($contatos as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>">
                <td><?= e($c['email']) ?></td>
                <td class="acoes">
                    <button class="check <?= $c['ativo'] ? 'checked' : '' ?>"></button>
                    <button class="delete"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="contato.php?cod-cliente=<?= $_GET['cod-cliente'] ?>" class="button novo"></a>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="contatos-cliente.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>