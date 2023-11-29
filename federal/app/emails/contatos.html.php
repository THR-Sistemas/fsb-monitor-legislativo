<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="contatos.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Contatos</div>
    </header>

    <table>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>" data-nome="<?= e($c['nome']) ?>">
                <td><a href="contatos-cliente.php?cod-cliente=<?= $c['codigo'] ?>"><?= e($c['nome']) ?></a></td>
                <td class="num"><?= $c['contatos_ativos'] ?></td>
                <td class="acoes">
                    <a href="contatos-cliente.php?cod-cliente=<?= $c['codigo'] ?>" class="button view"></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="contatos.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>