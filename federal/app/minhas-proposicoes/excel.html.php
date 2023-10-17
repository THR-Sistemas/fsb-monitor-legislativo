<table>
    <thead>
    <tr>
        <th>Código</th>
        <th>Tipo</th>
        <th>Número</th>
        <th>Ano</th>
        <th>UF</th>
        <th>Município</th>
        <th>Temas</th>
        <th>Status</th>
        <th>Última tramitação data</th>
        <th>Última tramitação tipo movimento</th>
        <th>Última tramitação comissão</th>
        <th>Última tramitação relator</th>
        <th>Última tramitação descrição</th>
        <th>Ementa</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($proposicoes as $p): ?>
        <tr>
            <td><?= $p['codigo'] ?></td>
            <td><?= $p['tipo'] ?></td>
            <td><?= $p['numero'] ?></td>
            <td><?= $p['ano'] ?></td>
            <td><?= $p['uf'] ?></td>
            <td><?= $p['municipio'] ?></td>
            <td><?= implode(', ', $p['temas']) ?></td>
            <td><?= $p['status'] ?></td>
            <td><?= $p['tramitacoes'][0]['data_tramitacao'] ?? '' ?></td>
            <td><?= $p['tramitacoes'][0]['tipo_movimento'] ?? '' ?></td>
            <td><?= $p['tramitacoes'][0]['comissao'] ?? '' ?></td>
            <td><?= $p['tramitacoes'][0]['relator'] ?? '' ?></td>
            <td><?= $p['tramitacoes'][0]['descricao'] ?? '' ?></td>
            <td><?= $p['ementa'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>