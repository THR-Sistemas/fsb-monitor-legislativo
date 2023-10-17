<?php $template = new templates\Elite(['index.css'], ['index.js']) ?>

<?php $template->inicioCorpo() ?>

    <h1>Perfil de <?= e($nome) ?></h1>

    <div class="card" id="formulario">
        <div class="campos">
            <div class="campo">
                <div class="rotulo">
                    <label>Nome</label>
                    <span class="required">*</span>
                </div>
                <div class="controle">
                    <input type="text" id="nome" value="<?= e($nome) ?>" required>
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label>E-mail</label>
                    <span class="required">*</span>
                </div>
                <div class="controle">
                    <input type="email" id="email" value="<?= e($email) ?>" required readonly>
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label>Perfil</label>
                    <span class="required">*</span>
                </div>
                <div class="controle">
                    <select id="perfil" required disabled>
                        <option value=""></option>
                        <?php foreach ($perfis as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $k == $perfil ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label>Conta</label>
                    <span class="required">*</span>
                </div>
                <div class="controle">
                    <select id="cod-conta" required disabled>
                        <option value=""></option>
                        <?php foreach ($contas as $conta): ?>
                            <option
                                    value="<?= $conta['codigo'] ?>"
                                <?= $conta['codigo'] == $cod_conta ? 'selected' : '' ?>>
                                <?= e($conta['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo">
                    <label>Usuário</label>
                </div>
                <div class="controle">
                    <input type="text" id="usuario" value="<?= e($nome_usuario) ?>">
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo">
                <div class="rotulo"><label>Apelido</label></div>
                <div class="controle">
                    <input type="text" id="apelido" value="<?= e($apelido) ?>">
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo oculto">
                <div class="rotulo"><label>Informar senha</label></div>
                <div class="controle">
                    <input type="password" id="senha">
                    <div class="ajuda"></div>
                </div>
            </div>
            <div class="campo oculto">
                <div class="rotulo"><label>Repetir senha</label></div>
                <div class="controle">
                    <input type="password" id="senha2">
                    <div class="ajuda"></div>
                </div>
            </div>
        </div>
        <div class="botoes">
            <a class="botao principal" onclick="salva()">Salvar</a>
            <a class="botao" onclick="trocar_senha(this)">Trocar senha</a>
        </div>
        <div id="criado-alterado">
            <p>
                Criado <span id="sp-criacao">em <?= $criacao ?></span>
            </p>
            <p>
                Alterado <span id="sp-alteracao">em <?= $alteracao ?></span>
            </p>
        </div>
    </div>

<?php $template->fimCorpo() ?>

<?php $template->renderiza() ?>