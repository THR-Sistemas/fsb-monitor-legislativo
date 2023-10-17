<?php use modelo\Usuario;

$template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="ato.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <input type="hidden" id="codigo" value="<?= $codigo ?>">

    <header>
        <button class="voltar"></button>
        <span class="banner"><?= $ato ?></span>
    </header>

    <div id="ato" class="<?= $classeAssociado ?>">
        <div class="botoes">
            <button class="primario" id="b-acompanhar">Incluir nos meus atos</button>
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
        <div class="campo">
            <p>Ementa</p>
            <div><?= $ementa ?></div>
        </div>
        <?php if ($link): ?>
            <div class="campo link">
                <div>
                    <a href="<?= $link ?>" target="_blank">Link original</a>
                </div>
            </div>
        <?php endif; ?>
        <div class="campo meio">
            <p>Data</p>
            <div><?= $data ?></div>
        </div>
        <div class="campo meio">
            <p>Data diário</p>
            <div><?= $dataDiario ?></div>
        </div>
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
        <div class="campo">
            <p>Íntegra</p>
            <div><?= $integra ?></div>
        </div>
        <div class="campo">
            <p>Explicação</p>
            <div><?= $explicacao ?></div>
        </div>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="ato.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>