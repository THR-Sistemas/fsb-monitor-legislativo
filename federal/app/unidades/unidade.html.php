<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="unidade.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <header>
        <a href="index.php" class="button voltar"></a>
        <a href="../index.php" class="logo"></a>
        <span class="banner"><?= $titulo ?></span>
    </header>
    <form>
        <input type="hidden" id="codigo" name="codigo" value="<?= $codigo ?>">
        <div class="campos">
            <div class="campo">
                <div class="rotulo"><label for="nome">Nome</label></div>
                <div class="controle">
                    <input type="text" id="nome" name="nome" required value="<?= e($nome) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="email">E-mail</label></div>
                <div class="controle">
                    <input type="email" id="email" name="email" required value="<?= e($email) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="cep">CEP</label></div>
                <div class="controle">
                    <input type="text" id="cep" name="cep" class="cep" required value="<?= e($cep) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo">
                <div class="rotulo"><label for="endereco">Endereço</label></div>
                <div class="controle">
                    <textarea name="endereco" id="endereco" required><?= e($endereco) ?></textarea>
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-numero">
                <div class="rotulo"><label for="numero">Número</label></div>
                <div class="controle">
                    <input type="text" id="numero" name="numero" required value="<?= e($numero) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-complemento">
                <div class="rotulo"><label for="complemento">Complemento</label></div>
                <div class="controle">
                    <input type="text" id="complemento" name="complemento" value="<?= e($complemento) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-bairro">
                <div class="rotulo"><label for="bairro">Bairro</label></div>
                <div class="controle">
                    <input type="text" id="bairro" name="bairro" required value="<?= e($bairro) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-uf">
                <div class="rotulo"><label for="uf">UF</label></div>
                <div class="controle">
                    <input type="text" id="uf" name="uf" required value="<?= e($uf) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-cidade">
                <div class="rotulo"><label for="cidade">Cidade</label></div>
                <div class="controle">
                    <input type="text" id="cidade" name="cidade" required value="<?= e($cidade) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-telefone1">
                <div class="rotulo"><label for="telefone1">Telefone</label></div>
                <div class="controle">
                    <input type="tel" id="telefone1" name="telefone1" required value="<?= e($telefone1) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-telefone2">
                <div class="rotulo"><label for="telefone2">Telefone</label></div>
                <div class="controle">
                    <input type="tel" id="telefone2" name="telefone2" value="<?= e($telefone2) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
            <div class="campo" id="c-telefone3">
                <div class="rotulo"><label for="telefone3">Telefone</label></div>
                <div class="controle">
                    <input type="tel" id="telefone3" name="telefone3" value="<?= e($telefone3) ?>">
                </div>
                <div class="mensagem"></div>
            </div>
        </div>
        <div class="botoes">
            <a href="index.php" class="button link">Cancelar</a>
            <button class="primario">Salvar</button>
        </div>
    </form>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="unidade.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>