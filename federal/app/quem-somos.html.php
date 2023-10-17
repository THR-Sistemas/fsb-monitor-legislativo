<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="quem-somos.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div class="esteira"></div>
    <div id="conteudo">
        <div class="arte"></div>
        <div class="texto">
            <h1>Quem somos</h1>
            <h2>Somos sua segurança jurídica, mas pode nos chamar de parceiros, mesmo.</h2>
            <p>
                Precisa marcar presença dentro das Casas Legislativas e acompanhar os projetos de lei que impactem
                seu negócio? Somos uma extensão da sua empresa nos núcleos dos Poderes Executivo e Legislativo.
            </p>
            <p>
                Há 16 anos oferecemos a cobertura mais completa dos PLs em tramitação na União, estados, DF e
                municípios. Filtramos e entregamos, com agilidade, as informações de que você precisa para tomar
                decisões e se adiantar a qualquer imprevisto. E, claro, somos sempre acessíveis para tirar dúvidas
                ou receber novas demandas.
            </p>
        </div>
    </div>
    <div class="grafismo"></div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="quem-somos.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>