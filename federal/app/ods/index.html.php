<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <div class="banner">Ordens do Dia</div>
    </header>
    <table class="cards mob">
        <thead>
        <tr>
            <th>Data</th>
            <th>Sessão</th>
            <th>Atualização</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($ods as $od): ?>
            <tr>
                <td data-th="Data"><?= e($od['data_h']) ?></td>
                <td data-th="Sessão"><?= e($od['sessao']) ?></td>
                <td data-th="Atualização"><?= e($od['criacao_h']) ?></td>
                <td class="acoes">
                    <a href="<?= $od['link'] ?>" class="button open-in-new" target="_blank"></a>
                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>