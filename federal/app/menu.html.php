<?php
use modelo\Usuario;

?>
<?php if (Aut::$perfil == Usuario::PERFIL_MASTER): ?>
    <menu>
        <header class="estatico">
            <button class="voltar" title="Voltar"></button>
            <a class="logo" href="<?= SITE ?>app/index.php"></a>
        </header>
        <section>
            <a href="<?= SITE ?>app/usuarios/index.php">Usuários</a>
            <a href="<?= SITE ?>app/unidades/index.php">Unidades</a>
            <a href="<?= SITE ?>app/contas/index.php">Contas</a>
        </section>
        <section>
            <a href="#" id="menu-tema"></a>
            <a href="#" id="menu-install" class="oculto">Instalar app</a>
            <a href="<?= SITE ?>app/sobre/index.php">Sobre</a>
            <a href="<?= SITE ?>app/entrar/sai.php">Sair</a>
        </section>
    </menu>
<?php elseif (Aut::$perfil == Usuario::PERFIL_ADMIN): ?>
    <menu>
        <header class="estatico">
            <button class="voltar" title="Voltar"></button>
            <a class="logo" href="<?= SITE ?>app/index.php"></a>
        </header>
        <section>

        </section>
        <section>
            <a href="#" id="menu-tema"></a>
            <a href="#" id="menu-install" class="oculto">Instalar app</a>
            <a href="<?= SITE ?>app/sobre/index.php">Sobre</a>
            <a href="<?= SITE ?>app/entrar/sai.php">Sair</a>
        </section>
    </menu>
<?php elseif (Aut::$perfil == Usuario::PERFIL_CLIENTE): ?>
    <menu>
        <header class="estatico">
            <button class="voltar" title="Voltar"></button>
            <a class="logo" href="<?= SITE ?>app/index.php"></a>
        </header>
        <section>
            <a href="<?= SITE ?>app/minhas-proposicoes/index.php">Minhas proposições</a>
        </section>
        <section>
            <a href="#" id="menu-tema"></a>
            <a href="#" id="menu-install" class="oculto">Instalar app</a>
            <a href="<?= SITE ?>app/sobre/index.php">Sobre</a>
            <a href="<?= SITE ?>app/entrar/sai.php">Sair</a>
        </section>
    </menu>
<?php else: ?>
    <menu>
        <header class="estatico">
            <button class="voltar" title="Voltar"></button>
            <a class="logo" href="<?= SITE ?>app/index.php"></a>
        </header>
        <section>
            <!--            <a href="--><? //= SITE ?><!--app/home.php">Home</a>-->
            <a href="<?= SITE ?>app/entrar/index.php">Entrar</a>
        </section>
        <section>
            <a href="#" id="menu-tema"></a>
            <a href="#" id="menu-install" class="oculto">Instalar app</a>
            <a href="<?= SITE ?>app/sobre/index.php">Sobre</a>
        </section>
    </menu>
<?php endif; ?>