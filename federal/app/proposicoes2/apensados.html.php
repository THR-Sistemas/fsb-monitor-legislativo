<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="apensados.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Apensados <?= $proposicao ?></div>
    </header>

    <a href="apensado.php?codigo=<?= $codigo ?>" class="button novo"></a>

    <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">

    <table class="cards mob">
        <tbody>
        <?php foreach ($apensadas as $a): ?>
            <tr data-codigo="<?= $a['codigo'] ?>">
                <td>
                    <?= "{$a['tipo']} {$a['numero']}/{$a['ano']}" ?>
                </td>
                <td><?= e($a['localidade']) ?></td>
                <td class="ementa"><div><?= e($a['ementa']) ?></div></td>
                <td class="acoes">
                    <a href="capa.php?codigo=<?= $a['codigo'] ?>" class="button description"></a>
                    <a href="tramitacoes.php?codigo=<?= $a['codigo'] ?>" class="button history"></a>
                    <a href="comissoes-futuras.php?codigo=<?= $a['codigo'] ?>" class="button update"></a>
                    <a href="apensados.php?codigo=<?= $a['codigo'] ?>" class="button cable"></a>
                    <button class="close"></button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>


<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="apensados.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>