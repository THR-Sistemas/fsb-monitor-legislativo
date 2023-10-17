<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="autor.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
<?php if (Aut::logado()): ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Autor</div>
    </header>

    <form>
        <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">
        <div class="campos">
            <div class="campo">
                <div class="rotulo"><label for="nome">Nome</label></div>
                <div class="controle">
                    <input type="text" id="nome" name="nome" value="<?= e($nome) ?>" required>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="nome-parlamentar">Nome parlamentar</label></div>
                <div class="controle">
                    <input type="text"
                           id="nome-parlamentar"
                           name="nome-parlamentar"
                           value="<?= e($nomeParlamentar) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-municipio">
                <div class="rotulo">
                    <label for="municipio">Município</label>
                </div>
                <div class="controle">
                    <span id="sp-municipio"></span>
                    <a href="#municipios" class="button search"></a>
                    <button type="button" class="close"></button>
                    <input type="hidden" id="municipio" name="municipio" value="<?= $municipio ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="uf">UF</label>
                </div>
                <div class="controle">
                    <select id="uf" name="uf" required>
                        <option value=""></option>
                        <?php foreach ($ufs as $u): ?>
                            <option value="<?= $u ?>" <?= $u == $uf ? 'selected' : '' ?> ><?= $u ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="partido">Partido</label></div>
                <div class="controle">
                    <select id="partido" name="partido">
                        <option value=""></option>
                        <?php foreach ($partidos as $p): ?>
                            <option value="<?= e($p) ?>" <?= $p == $partido ? 'selected' : '' ?> >
                                <?= e($p) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="poder">Poder</label>
                </div>
                <div class="controle">
                    <select id="poder" name="poder">
                        <option value=""></option>
                        <?php foreach ($poderes as $p): ?>
                            <option value="<?= $p ?>" <?= $poder == $p ? 'selected' : '' ?> ><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <button class="primario" id="b-salvar">Salvar</button>
        </div>
    </form>

    <div id="municipios" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-municipio" placeholder="Pesquisar município">
        </header>
        <div id="resultado-municipios"></div>
    </div>

<?php endif; ?>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="autor.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>