<?php $template = new \tpl\monitor\Email(\tpl\monitor\Email::TEMA_VERDE) ?>
<?php $template->titulo = 'Atualizações dos Atos do Executivo' ?>
<?php $template->iniMain() ?>
    <tr>
        <td style="color: <?= $template->corForteTema ?>; padding: 1rem; font-weight: bold; font-size: 1rem">
            Período: últimas 24 horas
        </td>
    </tr>
<?php foreach ($usuario['atos'] as $uf => $atos): ?>
    <tr>
        <td style="border-bottom: 2px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
            color: <?= $template->corForteTema ?>">
            <?= e($uf) ?>
        </td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <?php foreach ($atos as $p): ?>
        <tr>
            <td style="border-left: 8px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
                background: <?= $template->corFracaTema ?>">
                <p>
                    <b><a style="color: black" href="<?= $p['endpoint'] ?>"> <?= e($p['identificacao']) ?> </a></b>
                    <?php if ($p['novidade'] == 1): ?>
                        <span style="background: <?= $template->corForteTema ?>;
                            color: white;
                            border-radius: 4px;
                            font-size: 0.8rem;">
                            &nbsp;&nbsp;NOVIDADE!&nbsp;&nbsp;
                        </span>
                    <?php endif; ?>
                </p>
                <p>
                    <?= $p['ementa'] ?>
                </p>
            </td>
        </tr>
        <tr>
            <td style="height: 0.75rem"></td>
        </tr>
    <?php endforeach; ?>
<?php endforeach; ?>
<?php $template->fimMain(); ?>
<?php $template->renderiza() ?>