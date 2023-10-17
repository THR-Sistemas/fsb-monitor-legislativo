<?php $template = new templates\GaidoDev() ?>

<?php $template->iniCss(); ?>
    <link rel="stylesheet" href="index.css">
<?php $template->fimCss() ?>

<?php $template->iniMain(); ?>

    <header>
        <button class="voltar"></button>
        <div class="banner">Usuários</div>
    </header>

    <a href="usuario.php" class="button novo"></a>

    <div id="pesquisa">
        <div id="wp-txt">
            <label for="txt">Nome, e-mail, status</label>
            <input type="search" id="txt">
        </div>
        <div>
            <label for="cod-conta">Conta</label>
            <select id="cod-conta">
                <option value=""></option>
                <?php foreach ($contas as $c): ?>
                    <option value="<?= $c['codigo'] ?>"><?= e($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="perfil">Perfil</label>
            <select id="perfil">
                <option value=""></option>
                <?php foreach ($perfis as $k => $v): ?>
                    <option value="<?= $k ?>"><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="filter" id="b-filtrar"></button>
    </div>

    <div id="resultado">
        <table class="cards mob">
            <thead>
            <tr>
                <th>Nome</th>
                <th class="master-only">Conta</th>
                <th>E-mail</th>
                <th>Perfil</th>
                <th>Status</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr data-codigo="<?= $u['codigo'] ?>"
                    data-nome="<?= e($u['nome']) ?>"
                    data-email="<?= e($u['nome']) ?>"
                    data-celular="<?= e($u['celular']) ?>"
                    data-indice="<?= e($u['indice']) ?>"
                    data-perfil="<?= $u['perfil'] ?>"
                    data-cod-conta="<?= $u['cod_conta'] ?>"
                >
                    <td data-th="Nome"><?= e($u['nome']) ?></td>
                    <td data-th="Conta" class="master-only"><?= e($u['conta']) ?></td>
                    <td data-th="E-mail"><?= e($u['email']) ?></td>
                    <td data-th="Perfil"><?= e($u['nome_perfil']) ?></td>
                    <td data-th="Status"><?= e($u['nome_status']) ?></td>
                    <td class="acoes">
                        <a class="button edit" href="usuario.php?codigo=<?= $u['codigo'] ?>"></a>
                        <button class="delete"></button>
                        <?php if ($master || $admin): ?>
                            <a class="button person" href="personifica.php?codigo=<?= $u['codigo'] ?>"></a>
                        <?php endif; ?>
                        <button class="share"></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="modal" id="m-excluir" data-esc>
        <section>
            <p>
                Confirma a exclusão de <span id="sp-nome"></span>?
                Isso não pode ser desfeito.
            </p>
            <div class="botoes">
                <button class="link" id="b-cancela-exclusao">Cancelar</button>
                <button class="perigo" id="b-exclui">Excluir</button>
            </div>
        </section>
    </div>

    <div class="modal" id="m-share" data-esc>
        <section>
            <h1>Compartilhar acesso de <span id="share-nome"></span></h1>
            <div class="mais oculto">
                <p>
                    Um link seguro será gerado e o usuário poderá acessar sua conta diretamente, sem a necessidade de
                    usuário/senha.
                </p>
                <p>
                    Esse recurso é comumente utilizado quando você deseja fazer com que o usuário entre no sistema pela
                    primeira vez, diretamente em sua própria conta de usuário.
                </p>
            </div>
            <div class="botoes">
                <button id="b-email">E-mail</button>
                <button id="b-whats">WhatsApp</button>
                <a class="button link" id="b-mais">Saiba mais</a>
            </div>
        </section>
    </div>

    <div class="modal" id="filtro">
        <section>
            <div class="opcoes">
                <h2>Conta</h2>
                <div class="grupo conta">
                    <?php foreach ($contas as $c): ?>
                        <a sel data-value="<?= $c['codigo'] ?>"><?= e($c['nome']) ?></a>
                    <?php endforeach; ?>
                </div>
                <h2>Perfil</h2>
                <div class="grupo perfil">
                    <?php foreach ($perfis as $k => $v): ?>
                        <a data-value="<?= $k ?>"><?= e($v) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="botoes">
                <button>Aplicar</button>
            </div>
        </section>
    </div>

<?php $template->fimMain(); ?>

<?php $template->iniJs(); ?>
    <script type="module" src="index.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>