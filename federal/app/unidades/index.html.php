<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <a href="unidade.php" class="button novo"></a>

    <table class="cards tab">
        <thead>
        <tr>
            <th>Unidade</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($unidades as $u): ?>
            <tr data-codigo="<?= $u['codigo'] ?>" data-nome="<?= e($u['nome']) ?>">
                <td><?= e($u['nome']); ?></td>
                <td class="acoes">
                    <a class="button person" href="usuarios.php?cod-unidade=<?= $u['codigo'] ?>"></a>
                    <a class="button edit" href="unidade.php?codigo=<?= $u['codigo'] ?>"></a>
                    <button class="delete"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="modal" id="m-excluir" data-esc>
        <section>
            <p>
                Confirma a exclusão de <span id="sp-nome"></span>?
                Isso não pode ser revertido.
            </p>
            <div class="botoes">
                <button class="link">Cancelar</button>
                <button class="perigo">Excluir</button>
            </div>

        </section>
    </div>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>