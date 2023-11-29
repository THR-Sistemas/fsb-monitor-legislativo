<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="capa.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Cadastrar proposição</div>
    </header>

    <form>
        <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">
        <div class="campos">
            <?php if ($codigo): ?>
                <div class="campo">
                    <div class="rotulo">
                        <label>Criado em</label>
                    </div>
                    <div class="controle">
                        <span><?= $criacao ?></span>
                    </div>
                </div>
            <?php endif; ?>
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
            <div class="campo terco">
                <div class="rotulo">
                    <label for="tipo">Tipo</label>
                </div>
                <div class="controle">
                    <select id="tipo" name="tipo" required>
                        <option value=""></option>
                        <?php foreach ($tipos as $t): ?>
                            <option value="<?= e($t['sigla']) ?>" <?= $t['sigla'] == $tipo ? 'selected' : '' ?>>
                                <?= e($t['sigla']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo terco">
                <div class="rotulo">
                    <label for="numero">Número</label>
                </div>
                <div class="controle">
                    <input type="number" id="numero" name="numero" required value="<?= $numero ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo terco">
                <div class="rotulo">
                    <label for="ano">Ano</label>
                </div>
                <div class="controle">
                    <input type="number" id="ano" name="ano" required value="<?= $ano ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label>Ementa</label>
                </div>
                <div class="controle">
                    <div id="editor-ementa"></div>
                    <textarea name="ementa" id="ementa" required><?= $ementa ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-link">
                <div class="rotulo">Link</div>
                <div class="controle">
                    <input type="text" id="link" name="link" value="<?= e($link) ?>">
                    <a target="_blank" class="button open-in-new"></a>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="poder">Poder</label>
                </div>
                <div class="controle checks">
                    <?php foreach ($poderes as $p): ?>
                        <label>
                            <input type="radio" name="poder" value="<?= $p ?>" <?= $p == $poder ? 'checked' : '' ?>>
                            <?= $p ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-autores">
                <div class="rotulo">
                    <label>Autor</label>
                </div>
                <div class="controle">
                    <input type="hidden" id="autores" name="autores">
                    <div class="autores"></div>
                    <a class="button flat" id="b-incluir-autor" href="#autores">Incluir autor</a>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="acompanhada">Acompanhada</label>
                </div>
                <div class="controle checks">
                    <label>
                        <input type="radio" name="acompanhada" value="1" <?= $acompanhada ? 'checked' : '' ?>>
                        Sim
                    </label>
                    <label>
                        <input type="radio" name="acompanhada" value="0" <?= !$acompanhada ? 'checked' : '' ?>>
                        Não
                    </label>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo meio">
                <div class="rotulo">
                    <label for="data">Data</label>
                </div>
                <div class="controle">
                    <input type="date" id="data" name="data" required value="<?= $data ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo meio">
                <div class="rotulo">
                    <label for="data-diario">Data diário</label>
                </div>
                <div class="controle">
                    <input type="date" id="data-diario" name="data-diario" required value="<?= $dataDiario ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo meio">
                <div class="rotulo">
                    <label for="status">Status</label>
                </div>
                <div class="controle">
                    <select id="status" name="status" required>
                        <option value=""></option>
                        <?php foreach ($stati as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $k == $status ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo meio">
                <div class="rotulo">
                    <label for="regime">Regime</label>
                </div>
                <div class="controle">
                    <select id="regime" name="regime" required>
                        <option value=""></option>
                        <?php foreach ($regimes as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $k == $regime ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label for="forma-tramitacao">Forma tramitacao</label>
                </div>
                <div class="controle">
                    <select id="forma-tramitacao" name="forma-tramitacao" required>
                        <option value=""></option>
                        <?php foreach ($formasTramitacao as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $k == $formaTramitacao ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
            <button class="primario" id="b-salvar">Salvar</button>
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

    <div id="t-autores" class="tela">
        <header>
            <button class="voltar"></button>
            <input type="search" id="search-autor" placeholder="Pesquisar autor">
        </header>
        <div id="resultado-autores"></div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="capa.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>