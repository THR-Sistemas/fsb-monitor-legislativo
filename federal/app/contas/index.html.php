<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <a href="conta.php" class="button novo"></a>

    <table>
        <thead>
        <tr>
            <th>Conta</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($contas as $c): ?>
            <tr data-codigo="<?= $c['codigo'] ?>" data-nome="<?= $c['nome'] ?>">
                <td><?= e($c['nome']) ?></td>
                <td class="acoes">
                    <button class="<?= $c['classe_ativa'] ?>"></button>
                    <a class="button edit" href="conta.php?codigo=<?= $c['codigo'] ?>"></a>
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