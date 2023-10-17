<?php use modelo\Usuario; ?>

<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="../core/templates/gaidodev/css/botoes-opcao.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>
    <?php if (Aut::$perfil == Usuario::PERFIL_CLIENTE): ?>
        <div class="botoes">
            <a class="button new-feature" href="minhas-proposicoes2/index.php">Minhas proposições</a>
            <a class="button" href="todas-proposicoes/index.php">Todas proposições</a>
            <a class="button" href="meus-atos/index.php">Meus atos</a>
            <a class="button" href="todos-atos/index.php">Todos atos</a>
            <a class="button" href="relatorios/index.php">Relatórios</a>
        </div>

        <a id="novidade" href="https://vimeo.com/789546310" target="_blank" class="shadow">
            <h2>Novidade</h2>
            <p>
                Filtro de "Minhas proposições" melhorado.
                Clique para assistir à demonstração
            </p>
        </a>

    <?php elseif (Aut::$perfil == Usuario::PERFIL_FUNCIONARIO): ?>
        <div class="botoes">
            <a class="button" href="sensor-movimento/index.php">Sensor de movimento</a>
            <a class="button" href="proposicoes2/index.php">Proposições</a>
            <a class="button new-feature" href="relatorios-admin/index.php">Relatórios</a>
            <a class="button" href="atos/index.php">Atos</a>
            <a class="button" href="pautas/index.php">Pautas</a>
            <a class="button" href="dou/index.php">DOU</a>
            <a class="button" href="ods/index.php">Ordens do Dia</a>
            <a class="button" href="sensor-do/index.php">Sensor D.O.</a>
            <a class="button" href="cadastros/index.php">Cadastros</a>
        </div>
    <?php elseif (Aut::$perfil == Usuario::PERFIL_DOU): ?>
        <div class="botoes">
            <a class="button" href="dou/index.php">DOU</a>
        </div>
    <?php else: ?>
        <div class="botoes">
            <a class="button" href="sensor-movimento/index.php">Sensor de movimento</a>
            <a class="button" href="sensor-movimento/dominios/index.php">Sensor: últimas coletas</a>
            <a class="button" href="sensor-movimento/mudancas/index.php">Sensor: mudanças</a>
            <a class="button" href="proposicoes2/index.php">Proposições</a>
            <a class="button new-feature" href="relatorios-admin/index.php">Relatórios</a>
            <a class="button" href="atos/index.php">Atos</a>
            <a class="button" href="emails/index.php">Emails</a>
            <a class="button" href="pautas/index.php">Pautas</a>
            <a class="button" href="dou/index.php">DOU</a>
            <a class="button" href="ods/index.php">Ordens do Dia</a>
            <a class="button" href="sensor-do/index.php">Sensor D.O.</a>
            <a class="button" href="usuarios2/index.php">Usuários</a>
            <a class="button" href="cadastros/index.php">Cadastros</a>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>