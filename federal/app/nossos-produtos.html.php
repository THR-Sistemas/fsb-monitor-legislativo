<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="nossos-produtos.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div class="esteira"></div>
    <div class="largura-maxima">
        <div id="conteudo">
            <div>
                <h1>Nossos produtos</h1>
                <p><b>Estamos aqui para ajudá-lo a reduzir riscos e vislumbrar novas oportunidades.</b></p>
                <div class="quadro pl">
                    <div class="titulo">Monitor P.L.</div>
                    <p>
                        Nossa equipe monitora, diariamente, os projetos de lei apresentados nas casas legislativas do
                        país que tenham impacto direto no seu segmento econômico.
                    </p>
                    <p>
                        <b>Plano Premium</b> – Monitoramento de PLs de alta relevância para sua empresa.
                    </p>
                    <p>
                        <b>Plano Inteligente</b> – Análise de risco com cruzamento de dados sobre PLs apresentados em
                        todo o território nacional + envio de gráficos inteligentes com os resultados.
                    </p>
                </div>
            </div>
            <div>
                <div class="quadro ar">
                    <div class="titulo">Monitor A.R.</div>
                    <p>
                        Nossa equipe monitora, diariamente, os projetos de lei apresentados nas casas legislativas do
                        país que tenham impacto direto no seu segmento econômico.
                    </p>
                    <p>
                        <b>Plano Premium</b> – Monitoramento de PLs de alta relevância para sua empresa.
                    </p>
                    <p>
                        <b>Plano Inteligente</b> – Análise de risco com cruzamento de dados sobre PLs apresentados em
                        todo o território nacional + envio de gráficos inteligentes com os resultados.
                    </p>
                </div>
            </div>
        </div>
    </div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="nossos-produtos.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>