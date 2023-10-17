<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="ato.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner"><?= $titulo ?></div>
    </header>

    <form>
        <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">
        <input type="hidden" id="notifica" name="notifica" value="0">
        <div class="campos">
            <div class="campo" id="c-municipio">
                <div class="rotulo">
                    <label for="municipio">Município</label>
                </div>
                <div class="controle">
                    <input type="hidden" id="municipio" name="municipio" value="<?= $municipio ?>">
                    <span></span>
                    <a href="#municipios" class="button search"></a>
                    <button class="close"></button>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-uf">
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

            <div class="campo" id="c-sigla">
                <div class="rotulo">
                    <label for="sigla">Sigla</label>
                </div>
                <div class="controle">
                    <input type="hidden" id="sigla" name="sigla" value="<?= $sigla ?>">
                    <span>IBAMA/SEMAC</span>
                    <a class="button search" href="#siglas"></a>
                    <button class="close"></button>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo">
                <div class="rotulo">
                    <label for="tipo">Tipo</label>
                </div>
                <div class="controle">
                    <select id="tipo" name="tipo" required>
                        <option value=""></option>
                        <?php foreach ($tipos as $t): ?>
                            <option value="<?= e($t['nome']) ?>" <?= $tipo == $t['nome'] ? 'selected' : '' ?> >
                                <?= e($t['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo meio">
                <div class="rotulo">
                    <label for="numero">Número</label>
                </div>
                <div class="controle">
                    <input type="text" id="numero" name="numero" required value="<?= e($numero) ?>">
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo meio">
                <div class="rotulo">
                    <label for="ano">Ano</label>
                </div>
                <div class="controle">
                    <input type="text" id="ano" name="ano" required value="<?= e($ano) ?>">
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo">
                <div class="rotulo">
                    <label for="ementa">Ementa</label>
                </div>
                <div class="controle">
                    <div id="editor-ementa"></div>
                    <textarea name="ementa" id="ementa" required><?= $ementa ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo" id="c-link">
                <div class="rotulo"><label for="link">Link</label></div>
                <div class="controle">
                    <input type="text" id="link" name="link" value="<?= e($link) ?>">
                    <a target="_blank" class="button open-in-new"></a>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo meio">
                <div class="rotulo">
                    <label for="data">Data</label>
                </div>
                <div class="controle">
                    <input type="date" id="data" name="data" value="<?= e($data) ?>" required>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo meio">
                <div class="rotulo">
                    <label for="data-diario">Data diário</label>
                </div>
                <div class="controle">
                    <input type="date" id="data-diario" name="data-diario" value="<?= e($dataDiario) ?>" required>
                </div>
                <div class="mensagem"></div>
            </div>


            <div class="campo">
                <div class="rotulo">
                    <label for="setores">Setores</label>
                </div>
                <div class="controle checks setores">
                    <?php foreach ($setores as $s): ?>
                        <label>
                            <input type="checkbox"
                                   name="setor[]"
                                   value="<?= $s ?>"
                                <?= in_array($s, $setoresSelecionados) ? 'checked' : '' ?>>
                            <?= $s ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="segmentos">Segmentos</label>
                    <button class="flat" id="b-editar-segmentos">Editar</button>
                </div>
                <div class="controle segmentos">
                    <div class="selected"></div>
                    <div class="all checks oculto">
                        <?php foreach ($segmentos as $s): ?>
                            <label>
                                <input type="checkbox"
                                       name="segmento[]"
                                       value="<?= $s['codigo'] ?>"
                                    <?= $s['sel'] ? 'checked' : '' ?>
                                       data-nome="<?= e($s['nome']) ?>">
                                <?= e($s['nome']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="assuntos">Assuntos</label>
                    <button class="flat" id="b-editar-assuntos">Editar</button>
                </div>
                <div class="controle assuntos">
                    <div class="selected"></div>
                    <div class="all checks oculto">
                        <?php foreach ($assuntos as $a): ?>
                            <label>
                                <input type="checkbox"
                                       name="assunto[]"
                                       value="<?= $a['codigo'] ?>"
                                    <?= $a['sel'] ? 'checked' : '' ?>
                                       data-nome="<?= e($a['nome']) ?>">
                                <?= e($a['nome']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mensagem"></div>
            </div>


            <div class="campo">
                <div class="rotulo">
                    <label for="integra">Íntegra</label>
                </div>
                <div class="controle">
                    <div id="editor-integra"></div>
                    <textarea name="integra" id="integra"><?= $integra ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>

            <div class="campo">
                <div class="rotulo">
                    <label for="explicacao">Explicação</label>
                </div>
                <div class="controle">
                    <div id="editor-explicacao"></div>
                    <textarea name="explicacao" id="explicacao"><?= $explicacao ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
        </div>

        <div class="botoes">
            <button class="primario" id="b-salvar-notificar">Salva e notifica</button>
            <button class="primario" id="b-salvar">Salva</button>
            <button class="back">Voltar</button>
        </div>

    </form>

    <div id="municipios" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-municipio" placeholder="Pesquisar município">
        </header>
        <div id="resultado-municipios"></div>
    </div>

    <div id="siglas" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-sigla" placeholder="Pesquisar sigla">
        </header>
        <div id="resultado-siglas"></div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="ato.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>