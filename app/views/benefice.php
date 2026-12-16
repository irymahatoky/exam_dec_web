
<h2>Bénéfice total par tracteur</h2>

<table border="1">
    <tr>
        <th>Tracteur</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($resultats as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['immatriculation']) ?></td>
        <td><?= $r['benefice_total'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
