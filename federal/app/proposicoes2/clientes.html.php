<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="clientes.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Clientes <?= $proposicao ?></div>
    </header>

    <input type="hidden" id="codigo" value="<?= $codigo ?>">

    <table class="cards mob">
        <thead>
        <tr>
            <th>Cliente</th>
            <th>Associado</th>
            <th>Tempo real</th>
            <th>Quem</th>
            <th>Quando</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>">
                <td data-th="Cliente"><?= e($c['usuario']) ?></td>
                <td data-th="Associado">
                    <button class="check <?= $c['associado'] ? 'checked' : '' ?> b-associar"></button>
                </td>
                <td data-th="Tempo real">
                    <button class="check <?= $c['tempo_real'] ? 'checked' : '' ?> b-tempo-real"></button>
                </td>
                <td data-th="Quem"><?= $c['associador'] ?></td>
                <td data-th="Quando"><?= $c['criacao'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="botoes">
        <button class="primario" id="b-notifica">Notifica</button>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="clientes.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>