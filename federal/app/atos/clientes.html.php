<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="clientes.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Clientes <?= $ato ?></div>
    </header>

    <input type="hidden" id="codigo" value="<?= $codigo ?>">

    <table>
        <thead>
        <tr>
            <th>Cliente</th>
            <th>Associado</th>
            <th>Tempo real</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>">
                <td><?= e($c['usuario']) ?></td>
                <td class="acoes">
                    <button class="check <?= $c['associado'] ? 'checked' : '' ?> b-associar"></button>
                </td>
                <td>
                    <button class="check <?= $c['tempo_real'] ? 'checked' : '' ?> b-tempo-real"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="clientes.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>