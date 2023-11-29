<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <input type="search" id="txt" placeholder="Filtrar proposição">
        <button class="tune"></button>
    </header>
    <div id="resultado"></div>
    <a href="proposicao.php" class="button novo"></a>

    <div class="tela moda" id="tune">
        <input type="hidden" id="ordem">
        <div>
            <p>
                Ordenar por
            </p>
            <div class="checks">
                <label>
                    <input type="radio" name="ordem" value="mudanca-decrescente">
                    Última mudança decrescente
                </label>
                <label>
                    <input type="radio" name="ordem" value="mudanca-crescente">
                    Última mudança crescente
                </label>
                <label>
                    <input type="radio" name="ordem" value="coleta-decrescente">
                    Última coleta decrescente
                </label>
                <label>
                    <input type="radio" name="ordem" value="coleta-crescente">
                    Última coleta crescente
                </label>
                <label>
                    <input type="radio" name="ordem" value="cadastro-decrescente">
                    Cadastro decrescente
                </label>
                <label>
                    <input type="radio" name="ordem" value="cadastro-crescente">
                    Cadastro crescente
                </label>
            </div>
        </div>
    </div>


<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>