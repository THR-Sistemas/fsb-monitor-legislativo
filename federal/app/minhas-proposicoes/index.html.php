<?php use modelo\Usuario;

$template = new templates\GaidoDev() ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>

    <header>
        <button class="voltar"></button>
        <input type="search" placeholder="Pesquisar proposição">
        <button class="flat" id="b-recentes">Recentes</button>
        <button class="filter"></button>
        <a class="button download" target="_blank"></a>
    </header>

    <div id="proposicoes"></div>

    <div id="m-filter" class="modal" data-esc>
        <section>
            <div class="controles">
                <p>Status</p>
                <div class="stati checks">
                    <label>
                        <input type="radio" name="status" value="" checked>
                        tudo
                    </label>
                    <?php foreach ($stati as $status): ?>
                        <label>
                            <input type="radio" name="status" value="<?= $status['status'] ?>">
                            <?= $status['status'] ?> (<?= $status['f'] ?>)
                        </label>
                    <?php endforeach; ?>
                </div>
                <br>
                <p>Temas</p>
                <div class="temas checks">
                    <?php foreach ($temas as $t): ?>
                        <label>
                            <input type="checkbox"
                                   name="tema[]"
                                   value="<?= $t['codigo'] ?>"
                                   data-count="<?= $t['count'] ?>">
                            <?= e($t['tema']) ?> (<?= $t['count'] ?>)
                        </label>
                    <?php endforeach; ?>
                </div>
                <br>
                <p>UF</p>
                <div class="ufs checks">
                    <label>
                        <input type="radio" name="uf" value="" checked>
                        <span id="sp-tudo"></span>
                    </label>
                    <?php foreach ($ufs as $uf): ?>
                        <label>
                            <input type="radio" name="uf" value="<?= $uf['uf'] ?>" data-count="<?= $uf['count'] ?>">
                            <?= $uf['uf'] ?> (<?= $uf['count'] ?>)
                        </label>
                    <?php endforeach; ?>
                </div>
                <br>
                <p>Município</p>
                <div class="municipios checks"></div>
            </div>
            <div class="botoes">
                <button id="b-cancela-filtro">Limpar</button>
                <button class="primario" id="b-aplica-filtro">Aplicar</button>
            </div>
        </section>
    </div>

<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>