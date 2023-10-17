<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>

    <header>
        <button class="voltar"></button>
        <input type="search" placeholder="Pesquisar tipo">
    </header>

    <table class="cards mob">
        <tbody>
        <?php foreach ($tipos as $tipo): ?>
            <tr data-codigo="<?= $tipo['codigo'] ?>">
                <td>
                    <input type="text" class="nome" placeholder="Nome do tipo" value="<?= e($tipo['nome']) ?>">
                </td>
                <td class="acoes">
                    <button class="delete"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <button class="novo"></button>

<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>