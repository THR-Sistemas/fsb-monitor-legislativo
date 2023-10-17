<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="tramitacoes.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Tramitações <?= $proposicao ?></div>
    </header>

    <a href="tramitacao.php?cod-proposicao=<?= $codProposicao ?>" class="button novo"></a>

    <table class="cards mob">
        <thead>
        <tr>
            <th>Tramitação</th>
            <th>Movimento</th>
            <th>Tipo</th>
            <th>Comissão</th>
            <th>Relator</th>
            <th>Descrição</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($tramitacoes as $t): ?>
        <tr data-codigo="<?= $t['codigo'] ?>">
            <td data-th="Tramitação"><?= $t['data_tramitacao_h'] ?></td>
            <td data-th="Movimento"><?= $t['data_movimento_h'] ?></td>
            <td data-th="Tipo"><?= e($t['tipo_movimento']) ?></td>
            <td data-th="Comissão"><?= e($t['comissao']) ?></td>
            <td data-th="Relator"><?= e($t['relator']) ?></td>
            <td data-th="Descrição"><?= $t['descricao'] ?></td>
            <td class="acoes">
                <a href="tramitacao.php?codigo=<?= $t['codigo'] ?>" class="button edit"></a>
                <button class="delete"></button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="tramitacoes.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>