<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>

    <header>
        <button class="voltar"></button>
        <span class="banner">Setores</span>
    </header>

    <table>
        <tbody>
        <?php foreach ($setores as $s): ?>
            <tr>
                <td><?= $s ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p>
        Para editar setores, contacte o administrador.
    </p>

<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>