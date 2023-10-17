<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
<link rel="stylesheet" href="importar-proposicoes.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

<header>
    <button class="voltar"></button>
    <div class="banner">Copiar proposições para <?= e($nome) ?></div>
</header>

<input type="hidden" id="codigo" value="<?= $codigo ?>">

<table>
    <thead>
    <tr>
        <th>Cliente de origem</th>
        <th>Proposições</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($clientes as $c): ?>
    <tr data-codigo="<?= $c['codigo'] ?>">
        <td><?= e($c['nome']) ?></td>
        <td class="num"><?= $c['n'] ?></td>
        <td class="acoes">
            <button class="flat">Copiar</button>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
<script type="module" src="importar-proposicoes.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>

