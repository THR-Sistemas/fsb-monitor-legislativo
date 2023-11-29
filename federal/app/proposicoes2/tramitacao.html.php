<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="tramitacao.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Tramitação <?= $proposicao ?></div>
    </header>

    <form>
        <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">
        <input type="hidden" id="cod-proposicao" name="cod-proposicao" value="<?= $codProposicao ?>">
        <input type="hidden" id="notifica" name="notifica" value="0">
        <input type="hidden" id="uf" value="<?= $uf ?>">
        <input type="hidden" id="municipio" value="<?= $municipio ?>">

        <div class="botoes">
            <button class="primario" id="b-ultimo-preenchimento">Último preenchimento</button>
        </div>

        <div class="campos">
            <div class="campo meio">
                <div class="rotulo">
                    <label for="data-tramitacao">Data tramitação</label>
                </div>
                <div class="controle">
                    <input type="date"
                           id="data-tramitacao"
                           name="data-tramitacao"
                           required
                           value="<?= $dataTramitacao ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo meio">
                <div class="rotulo">
                    <label for="data-movimento">Data movimento</label>
                </div>
                <div class="controle">
                    <input type="date"
                           id="data-movimento"
                           name="data-movimento"
                           required
                           value="<?= $dataMovimento ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo apoio" id="c-comissao">
                <div class="rotulo">
                    <label for="cod-comissao">Comissão</label>
                </div>
                <div class="controle">
                    <input type="hidden" id="cod-comissao" name="cod-comissao" value="<?= $codComissao ?>" required>
                    <input type="hidden" id="nome-comissao" name="nome-comissao" value="<?= $nomeComissao ?>">
                    <span></span>
                    <button class="close"></button>
                    <a href="#comissoes" class="button search"></a>

                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo apoio" id="c-relator">
                <div class="rotulo">
                    <label for="cod-relator">Relator</label>
                </div>
                <div class="controle">
                    <input type="hidden" id="cod-relator" name="cod-relator" value="<?= $codRelator ?>" required>
                    <input type="hidden" id="nome-relator" name="nome-relator" value="<?= $nomeRelator ?>">
                    <span></span>
                    <button class="close"></button>
                    <a href="#relatores" class="button search"></a>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="cod-tipo-movimento">Tipo movimento</label>
                </div>
                <div class="controle">
                    <select id="cod-tipo-movimento" name="cod-tipo-movimento">
                        <option value=""></option>
                        <?php foreach ($tiposMovimento as $t): ?>
                            <option value="<?= $t['codigo'] ?>"
                                    class="<?= $t['classe'] ?>"
                                <?= $codTipoMovimento == $t['codigo'] ? 'selected' : '' ?> >
                                <?= e($t['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="descricao">Descrição</label>
                    <a class="button search" id="b-search-descricao" href="#descricoes"></a>
                </div>
                <div class="controle">
                    <div id="editor"></div>
                    <textarea name="descricao" id="descricao"><?= $descricao ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="integra">Íntegra</label>
                </div>
                <div class="controle">
                    <textarea name="integra" id="integra"><?= e($integra) ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <button class="primario" id="b-salva-notifica">Salva e notifica</button>
            <button class="primario" id="b-salva">Salva</button>
        </div>
    </form>

    <div id="comissoes" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-comissao" placeholder="Pesquisar comissão">
        </header>
        <div class="resultado"></div>
    </div>

    <div id="relatores" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-relator" placeholder="Pesquisar relator">
        </header>
        <div class="resultado"></div>
    </div>

    <div id="descricoes" class="tela">
        <header>
            <button class="voltar"></button>
            <div class="banner">Descrições mais comuns</div>
        </header>
        <div class="resultado"></div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="tramitacao.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>