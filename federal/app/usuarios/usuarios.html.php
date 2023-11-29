<table id="tabela">
    <thead>
    <tr>
        <th>Nome</th>
        <th class="col-email">E-mail</th>
        <th class="col-usuario">Usuário</th>
        <th>Perfil</th>
        <th>Status</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr data-codigo="<?= $u['codigo'] ?>" data-nome="<?= e($u['nome']) ?>">
            <td data-titulo="Nome"><a href="usuario.php?codigo=<?= $u['codigo'] ?>"><?= e($u['nome']) ?></a></td>
            <td data-titulo="E-mail" class="col-email"><?= $u['email'] ?></td>
            <td data-titulo="Usuário" class="col-usuario"><?= $u['usuario'] ?></td>
            <td data-titulo="Perfil"><?= $u['nome_perfil'] ?></td>
            <td data-titulo="Status"><?= $u['nome_status'] ?></td>
            <td class="acoes">
                <div>
                    <a class="alterar" href="usuario.php?codigo=<?= $u['codigo'] ?>"></a>
                    <a class="excluir" onclick="excluir(this)"></a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>