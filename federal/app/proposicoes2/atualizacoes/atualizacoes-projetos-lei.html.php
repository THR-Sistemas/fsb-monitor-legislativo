<?php $template = new \tpl\monitor\Email(\tpl\monitor\Email::TEMA_TURQUESA) ?>
<?php $template->titulo = 'Atualizações dos Projetos de Lei' ?>
<?php $template->iniMain() ?>
    <tr>
        <td style="color: <?= $template->corForteTema ?>; padding: 1rem; font-weight: bold; font-size: 1rem">
            Período: últimas 24 horas
        </td>
    </tr>
<?php foreach ($usuario['proposicoes'] as $uf => $proposicoes): ?>
    <tr>
        <td style="border-bottom: 2px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
            color: <?= $template->corForteTema ?>">
            <?= e($uf) ?>
        </td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <?php foreach ($proposicoes as $p): ?>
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
                <p style="display: flex; flex-flow: row wrap">
                    <?php foreach ($p['temas'] as $tema): ?>
                        <span style="padding: 0.25rem 0.5rem;
                            background: <?= $template->corForteTema ?>;
                            font-size: 0.9rem;
                            border-radius: 4px;
                            margin: 2px;
                            color: white">
                            <?= $tema ?>
                        </span>
                    <?php endforeach; ?>
                </p>
                <p>
                    <?= $p['ementa'] ?>
                </p>

                <?php if (count($p['tramitacoes'])): ?>
                    <p style="font-size: 0.9rem"><b>Última tramitação:</b></p>
                    <p style="font-size: 0.9rem">
                        <?= $p['tramitacoes'][0]['data_tramitacao_h'] ?> -
                        <?= $p['tramitacoes'][0]['tipo_movimento'] ?> -
                        <?= e($p['tramitacoes'][0]['comissao']) ?>
                    </p>
                    <p style="font-size: 0.9rem"><?= $p['tramitacoes'][0]['descricao'] ?></p>
                <?php endif; ?>
                <?php if ($p['impacto'] !== null): ?>
                    <p>
                        <b>Impacto:</b> <?= $p['impacto'] ?>
                    </p>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="height: 0.75rem"></td>
        </tr>
    <?php endforeach; ?>
<?php endforeach; ?>
<?php $template->fimMain(); ?>
<?php $template->renderiza() ?>