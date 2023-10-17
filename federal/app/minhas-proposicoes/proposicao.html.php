<?php use modelo\Usuario;

$template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="proposicao.css?v=20230223">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <input type="hidden" id="codigo" value="<?= $codigo ?>">

    <header>
        <button class="voltar"></button>
        <div class="banner"><?= e($proposicao) ?></div>
        <?php if ($admin): ?>
            <a href="../proposicoes2/capa.php?codigo=<?= $codigo ?>" class="button flat">Editar</a>
        <?php endif; ?>
    </header>

    <div id="proposicao" class="<?= $modoVisualizacao ?> <?= $classeAssociado ?>">
        <div class="botoes">
            <button class="primario" id="b-acompanhar">Acompanhar esta proposição</button>
            <button class="perigo" id="b-deixar-acompanhar">Deixar de acompanhar esta proposição</button>
        </div>
        <div class="campo acompanhar-tempo-real checks">
            <label>
                <input type="checkbox"
                       name="tempo-real"
                       id="tempo-real"
                       value="1" <?= $clienteAssociado['tempo_real'] == 1 ? 'checked' : '' ?>>
                Acompanhar tramitações em tempo real
            </label>
        </div>
        <div class="campo temas">
            <p><?= $rotuloTemas ?></p>
            <div class="tags">
                <?php foreach ($temas as $t): ?>
                    <span data-codigo="<?= $t['codigo'] ?>"
                          data-tema="<?= $t['tema'] ?>"
                          class="tema"><?= e($t['tema']) ?></span>
                <?php endforeach; ?>
                <button class="edit"></button>
            </div>
        </div>
        <?php if ($tramitacoes): ?>
            <div class="campo tramitacoes">
                <p><?= $rotuloTramitacoes ?></p>
                <div class="modos-visualizacao">
                    <button class="view-day" data-modo="day" title="Visualização de tramitações em cards"></button>
                    <button class="table-view" data-modo="grid" title="Visualização de tramitações em grid"></button>
                </div>
                <div>
                    <?php if ($modoVisualizacao == 'day'): ?>
                        <?php foreach ($tramitacoes as $t): ?>
                            <div class="tramitacao">
                                <div class="campo data-tramitacao">
                                    <p>Data</p>
                                    <div><?= $t['data_tramitacao_h'] ?></div>
                                </div>
                                <div class="campo data-movimento">
                                    <p>Movimento</p>
                                    <div><?= $t['data_movimento_h'] ?></div>
                                </div>
                                <div class="campo tipo">
                                    <p>Tipo</p>
                                    <div><?= e($t['tipo_movimento']) ?></div>
                                </div>
                                <div class="campo comissao">
                                    <p>Comissão</p>
                                    <div><?= e($t['comissao']) ?></div>
                                </div>
                                <div class="campo relator">
                                    <p>Relator</p>
                                    <div><?= e($t['relator']) ?></div>
                                </div>
                                <div class="campo descricao">
                                    <p>Descrição</p>
                                    <div><?= $t['descricao'] ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <table class="cards tab">
                            <thead>
                            <tr>
                                <th>Data tramitação</th>
                                <th>Tipo</th>
                                <th>Comissão</th>
                                <th>Relator</th>
                                <th>Descrição</th>
                                <td class="acoes"></td>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($tramitacoes as $t): ?>
                                <tr data-integra="<?= e($t['integra']) ?>">
                                    <td data-th="Data tramitação"><?= e($t['data_tramitacao_h']) ?></td>
                                    <td data-th="Tipo"><?= e($t['tipo_movimento']) ?></td>
                                    <td data-th="Comissão"><?= e($t['comissao']) ?></td>
                                    <td data-th="Relator"><?= e($t['relator']) ?></td>
                                    <td data-th="Descrição"><?= $t['descricao'] ?></td>
                                    <td class="acoes">
                                        <button class="article"></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                </div>
            </div>
        <?php else: ?>
            <div class="campo tramitacoes">
                <p>Sem tramitações</p>
            </div>
        <?php endif; ?>
        <div class="campo ementa">
            <p>Ementa</p>
            <div><?= $ementa ?></div>
        </div>
        <?php if ($autores): ?>
            <div class="campo autores">
                <p><?= $rotuloAutores ?></p>
                <div>
                    <?= implode(', ', $autores) ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($link): ?>
            <div class="campo link">
                <div>
                    <a href="<?= $link ?>" target="_blank">Link original</a>
                </div>
            </div>
        <?php endif; ?>
        <div class="campo data quarto">
            <p>Data</p>
            <div><?= $data ?></div>
        </div>
        <div class="campo data-diario quarto">
            <p>Data diário</p>
            <div><?= $dataDiario ?></div>
        </div>
        <div class="campo status quarto">
            <p>Status</p>
            <div><?= $status ?></div>
        </div>
        <div class="campo regime quarto">
            <p>Regime</p>
            <div><?= $regime ?></div>
        </div>
        <div class="campo forma-tramitacao meio">
            <p>Forma tramitação</p>
            <div><?= $formaTramitacao ?></div>
        </div>
        <?php if ($setores): ?>
            <div class="campo setores meio">
                <p><?= $rotuloSetores ?></p>
                <div>
                    <?= implode(', ', $setores) ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($segmentos): ?>
            <div class="campo segmentos">
                <p><?= $rotuloSegmentos ?></p>
                <div class="tags">
                    <?php foreach ($segmentos as $s): ?>
                        <span><?= e($s['nome']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($assuntos): ?>
            <div class="campo assuntos">
                <p><?= $rotuloAssuntos ?></p>
                <div class="tags">
                    <?php foreach ($assuntos as $a): ?>
                        <span><?= e($a['nome']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($integra): ?>
            <div class="campo integra">
                <p>Íntegra</p>
                <div><?= $integra ?></div>
            </div>
        <?php endif; ?>
        <?php if ($explicacao): ?>
            <div class="campo explicacao">
                <p>Explicação</p>
                <div><?= $explicacao ?></div>
            </div>
        <?php endif; ?>
        <?php if ($comissoesFuturas): ?>
            <div class="campo comissoes-futuras">
                <p><?= $rotuloComissoesFuturas ?></p>
                <div>
                    <?php foreach ($comissoesFuturas as $c): ?>
                        <div><?= e($c['nome']) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($apensadas): ?>
            <div class="campo apensadas">
                <p><?= $rotuloApensadas ?></p>
                <div>
                    <?php foreach ($apensadas as $a): ?>
                        <div><a href="proposicao.php?codigo=<?= $a['codigo'] ?>"><?= e($a['string']) ?></a></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="campo impacto">
            <p>Impacto</p>
            <div class="checks">
                <label>
                    <input type="radio" name="impacto" value="-3" <?= $impacto == '-3' ? 'checked' : '' ?>>
                    -3
                </label>
                <label>
                    <input type="radio" name="impacto" value="-2" <?= $impacto == '-2' ? 'checked' : '' ?>>
                    -2
                </label>
                <label>
                    <input type="radio" name="impacto" value="-1" <?= $impacto == '-1' ? 'checked' : '' ?>>
                    -1
                </label>
                <label>
                    <input type="radio" name="impacto" value="0" <?= $impacto == '0' ? 'checked' : '' ?>>
                    0
                </label>
                <label>
                    <input type="radio" name="impacto" value="1" <?= $impacto == '1' ? 'checked' : '' ?>>
                    1
                </label>
                <label>
                    <input type="radio" name="impacto" value="2" <?= $impacto == '2' ? 'checked' : '' ?>>
                    2
                </label>
                <label>
                    <input type="radio" name="impacto" value="3" <?= $impacto == '3' ? 'checked' : '' ?>>
                    3
                </label>
            </div>
        </div>
        <div class="campo descricao-impacto">
            <p>Descrição impacto</p>
            <div>
                <textarea name="descricao-impacto" id="descricao-impacto"><?= e($descricaoImpacto) ?></textarea>
            </div>
        </div>
        <div class="campo stakeholders">
            <p>Stakeholders</p>
            <div>
                <textarea name="stakeholders" id="stakeholders"><?= e($stakeholders) ?></textarea>
            </div>
        </div>
        <div class="campo cenario">
            <p>Cenário</p>
            <div>
                <textarea name="cenario" id="cenario"><?= e($cenario) ?></textarea>
            </div>
        </div>
        <div class="campo observacoes">
            <p>Observações</p>
            <div>
                <textarea name="observacoes" id="observacoes"><?= e($observacoes) ?></textarea>
            </div>
        </div>
        <div class="campo atuacao">
            <p>Atuação</p>
            <div>
                <textarea name="atuacao" id="atuacao"><?= e($atuacao) ?></textarea>
            </div>
        </div>
        <div class="campo nota-tecnica">
            <p>Nota técnica</p>
            <div>
                <textarea name="nota-tecnica" id="nota-tecnica"><?= e($notaTecnica) ?></textarea>
            </div>
        </div>
        <div class="campo arquivo">
            <form id="f-arquivo">
                <input type="hidden" name="codigo" value="<?= $codigo ?>">
                <input type="file" id="file" name="file">
                <input type="hidden" id="arquivo" value="<?= $arquivo ?>">
                <p>Arquivo</p>
                <div class="botoes" id="botoes-arquivo">
                    <button type="button" id="b-enviar-arquivo">Enviar</button>
                    <a href="<?= $arquivo ?>" target="_blank" id="b-baixar-arquivo" class="button">Baixar</a>
                    <button type="button" class="perigo" id="b-excluir-arquivo">Excluir</button>
                </div>
            </form>
        </div>
    </div>

    <div id="m-temas" class="modal" data-esc>
        <section>
            <header>
                <h1>Editar temas</h1>
            </header>
            <div class="temas checks"></div>
            <div id="ctn-novo-tema">
                <input type="text" placeholder="Novo tema">
                <button class="flat">Salvar</button>
            </div>
            <div class="botoes">
                <button class="primario">OK</button>
            </div>
        </section>
    </div>

    <div class="tela moda" id="integra">
        <div class="integra">
            <h1>Íntegra</h1>
            <br>
            <p></p>
            <br>
            <div class="botoes">
                <button class="back">Fechar</button>
            </div>
        </div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="proposicao.js?v=20230223"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>