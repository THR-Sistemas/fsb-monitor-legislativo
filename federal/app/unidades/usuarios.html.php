<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="usuarios.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <header>
        <a href="index.php" class="button voltar"></a>
        <span>Usuários de <?= e($nome) ?></span>
    </header>

    <table>
        <tbody>
        <?php foreach($usuarios as $u): ?>
        <tr data-codigo="<?= $u['codigo'] ?>">
            <td><?= e($u['nome']) ?></td>
            <td><?= e($u['nome_perfil']) ?></td>
            <td class="acoes">
                <button class="<?= $u['classe'] ?>"></button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="usuarios.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>