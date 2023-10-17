<?php $template = new \tpl\monitor\Email(\tpl\monitor\Email::TEMA_AZUL) ?>
<?php $template->titulo = 'Proposição deixou de ser acompanhada' ?>
<?php $template->iniMain() ?>
    <tr>
        <td>
            <table>
                <tr>
                    <td>Cliente</td>
                    <td><?= Aut::usuario()->getNome() ?></td>
                </tr>
                <tr>
                    <td>Proposição</td>

                    <td>
                        <a href="<?= SITE ?>/app/proposicoes2/capa.php?codigo=<?= $codigo ?>">
                            <?= $identificacao ?>
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
<?php $template->fimMain(); ?>
<?php $template->renderiza() ?>