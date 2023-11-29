<?php $template = new tpl\monitor\Email(tpl\monitor\Email::TEMA_TURQUESA) ?>
<?php $template->titulo = 'Atualizações dos Projetos de Lei' ?>
<?php $template->iniMain() ?>
    <tr>
        <td style="color: <?= $template->corForteTema ?>; padding: 1rem; font-weight: bold; font-size: 1rem">
            Período: últimas 24 horas
        </td>
    </tr>
    <tr>
        <td style="border-bottom: 2px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
            color: <?= $template->corForteTema ?>">
            Rio de Janeiro
        </td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td style="border-left: 4px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
            background: <?= $template->corFracaTema ?>">
            <p><b>Atualização 1</b></p>
            <p>
                Coisa
            </p>
        </td>
    </tr>
    <tr>
        <td>

        </td>
    </tr>
    <tr>
        <td style="border-left: 4px solid <?= $template->corForteTema ?>; font-size: 1rem; padding-left: 1rem;
            background: <?= $template->corFracaTema ?>">
            <p><b>Atualização 1</b></p>
            <p>
                Coisa
            </p>
        </td>
    </tr>
<?php $template->fimMain(); ?>
<?php $template->renderiza() ?>