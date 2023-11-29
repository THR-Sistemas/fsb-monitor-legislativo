<?php use modelo\Usuario; ?>

<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css?v=20230223">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <header>
        <button class="voltar"></button>
        <input type="search" placeholder="Pesquisar proposição">
        <button class="filter"></button>
        <a href="excel.php" class="button download"></a>
    </header>

    <form>
        <input type="hidden" id="search" name="search">
        <input type="hidden" id="impacto" name="impacto">
        <input type="hidden" id="status" name="status">
        <input type="hidden" id="temas" name="temas">
        <input type="hidden" id="uf" name="uf">
        <input type="hidden" id="municipio" name="municipio">
    </form>

    <div id="resultados"></div>
    <div id="proposicoes"></div>
    <div class="botoes">
        <button id="b-more">Carregar mais</button>
    </div>

    <div class="tela moda" id="filtro">
        <div>
            <p>Impacto</p>
            <div class="impacto checks">
                <?php for ($i = -3; $i < 4; $i++): ?>
                    <label class="impacto">
                        <input type="radio" name="impacto" value="<?= $i ?>">
                        <?= $i ?><span></span>
                    </label>
                <?php endfor; ?>
                <label class="impacto">
                    <input type="radio" name="impacto" value="4">
                    sem<span></span>
                </label>
            </div>
            <br>
            <p>Status</p>
            <div class="status checks">
                <?php foreach ($stati as $k => $v): ?>
                    <label class="status">
                        <input type="radio" name="status" value="<?= $k ?>">
                        <?= $v ?><span></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <br>
            <p>Temas</p>
            <div class="temas checks">
                <?php foreach ($temas as $t): ?>
                    <label class="tema">
                        <input type="checkbox" name="tema" value="<?= $t['codigo'] ?>" data-tema="<?= e($t['tema']) ?>">
                        <?= e($t['tema']) ?><span></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <br>
            <p>UF</p>
            <div class="ufs checks">
                <?php foreach ($ufs as $uf): ?>
                    <label class="uf">
                        <input type="radio" name="uf" value="<?= $uf['uf'] ?>">
                        <?= e($uf['uf']) ?><span></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <br>
            <p>Município</p>
            <div class="municipios checks">
                <?php foreach ($muns as $m): ?>
                    <label class="municipio">
                        <input type="radio" name="municipio" value="<?= $m['municipio'] . ' - ' . $m['uf'] ?>">
                        <?= e($m['municipio'] . ' - ' . $m['uf']) ?><span></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="controles">
                <div class="resultados"></div>
                <div class="botoes">
                    <button id="b-limpa">Limpar</button>
                    <button class="primario" id="b-filtra">OK</button>
                </div>
            </div>

        </div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js?v=2"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>