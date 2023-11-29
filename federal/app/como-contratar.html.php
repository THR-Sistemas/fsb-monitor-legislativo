<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="como-contratar.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div class="esteira"></div>
    <div id="conteudo">
        <div class="arte"></div>
        <div class="texto">
            <h1>Como contratar?</h1>
            <p>
                Nossos contratos são flexíveis. Você pode optar pelo monitoramento diário, semanal, quinzenal ou mensal.
                De acordo com seu perfil e necessidade, montamos seu plano e sua grade de serviços. Além dos materiais
                personalizados, todos os nossos parceiros têm acesso ilimitado ao banco de dados com Atos Normativos e à
                nossa área de notícias, com os assuntos que movimentaram a semana.
            </p>
            <h2>Conheça nossa Política de Privacidade</h2>
            <p>
                Sempre vale ressaltar que os dados relacionados ao seu negócio só poderão ser acessados por meio de
                senha, na área de assinantes.
            </p>
            <p>
                <a href="#">Política de Privacidade</a>
            </p>
            <h2>Quer conversar?</h2>
            <p>
                Entre em contato. Estamos sempre por aqui.
            </p>
            <p>
                <a href="fale-conosco.php">Fale conosco</a>
            </p>
        </div>
    </div>
    <div class="grafismo"></div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="como-contratar.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>