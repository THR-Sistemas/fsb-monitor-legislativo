<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="o-que-fazemos.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div class="esteira"></div>
    <div id="conteudo">
        <div class="arte"></div>
        <div class="texto">
            <h1>O que fazemos</h1>
            <h2>Inteligência em RELGOV: conectamos os mundos dos negócios e das relações governamentais.</h2>
            <p>
                Como uma consultoria legislativa, sabemos e valorizamos a importância do tempo como um ativo valioso.
                Com nosso serviço de inteligência em RELGOV, você não vai gastar tempo lendo o que não interessa, nem
                deixar de ter em mãos dados sensíveis para seu negócio. Monitoramos tudo, filtramos e compartilhamos
                rapidamente as informações que sejam relevantes para sua empresa. Além dos relatórios personalizados, a
                qualquer momento, você pode consultar nosso banco de dados, que é atualizado diariamente.
            </p>
            <p class="destaque">
                Rapidez, pontualidade, segurança e credibilidade da informação.
            </p>
        </div>
    </div>
    <div class="grafismo"></div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="o-que-fazemos.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>