<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <input type="search" id="search" placeholder="Pesquisar novos projetos">
        <div class="buttons">
            <button class="mais"></button>
            <div>
                <button id="b-opcoes-pesquisa">Opções de pesquisa</button>
                <a href="palavras-chaves.php" class="button">Palavras-chaves</a>
            </div>
        </div>
    </header>

    <div id="controles">
        <input type="date" id="data" value="<?= $data ?>">
    </div>

    <div id="resultado"></div>

    <div id="opcoes-pesquisa" class="modal">
        <section>
            <header>
                <h1>Opções de pesquisa</h1>
                <a class="fechar"></a>
            </header>
            <form>
                <div class="campos">
                    <div class="campo">
                        <div class="rotulo"></div>
                        <div class="controle checks">
                            <label>
                                Incluir descartados
                                <input type="checkbox" id="incluir-descartados" value="1">
                            </label>
                        </div>
                        <div class="mensagem"></div>
                    </div>
                </div>
            </form>
        </section>
    </div>


<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>