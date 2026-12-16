<?php

$e   = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$num = fn($v, $d = 2) => number_format((float) $v, $d, ',', ' ');
$pct = fn($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ''), '0'), ',');
$o   = fn($k, $d = '') => $old[$k] ?? $d;

$totSalaire = 0;
?>
<div class="card">
  <h2>Salaire journalier des chauffeurs</h2>

  <form method="get" action="/salaires" class="inline">
    <label>Date
      <input type="date" name="date" value="<?= $e($date ?? '') ?>">
    </label>
    <button type="submit">Filtrer</button>
    <?php if ($date): ?><a href="/salaires">Tout afficher</a><?php endif; ?>
  </form>

  <?php if (empty($lignes)): ?>
    <p>Aucune donnée.</p>
  <?php else: ?>
    <table class="data">
      <thead>
        <tr>
          <th>Date</th><th>Chauffeur</th><th>Tracteur</th>
          <th class="r">Recette du jour</th><th class="r">Minimum</th>
          <th class="r">Taux</th><th class="r">Salaire</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): $totSalaire += $l['salaire']; ?>
          <tr>
            <td><?= $e(date('d/m/Y', strtotime($l['date_jour']))) ?></td>
            <td><?= $e($l['chauffeur']) ?></td>
            <td><?= $e($l['immatriculation']) ?></td>
            <td class="r"><?= $num($l['recette_jour']) ?></td>
            <td class="r"><?= $num($l['versement_minimum']) ?></td>
            <td class="r"><?= $pct($l['taux_applique']) ?> %</td>
            <td class="r"><?= $num($l['salaire']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><td colspan="6">Total</td><td class="r"><?= $num($totSalaire) ?></td></tr>
      </tfoot>
    </table>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Pourcentages de salaire</h2>

  <?php if ($ok): ?><p class="pos">✔ Nouveau barème enregistré. Les salaires passés sont inchangés.</p><?php endif; ?>
  <?php if ($erreur): ?><p class="neg"><?= $e($erreur) ?></p><?php endif; ?>

  <form method="post" action="/salaires/taux" class="grid">
    <label>Date d'effet
      <input type="date" name="date_effet" min="<?= $e($dateMin) ?>" value="<?= $e($o('date_effet', $dateMin)) ?>" required>
    </label>
    <label>% si recette ≥ minimum
      <input type="number" name="taux_haut" step="0.01" min="0" max="100" value="<?= $e($o('taux_haut')) ?>" required>
    </label>
    <label>% si recette &lt; minimum
      <input type="number" name="taux_bas" step="0.01" min="0" max="100" value="<?= $e($o('taux_bas')) ?>" required>
    </label>
    <button type="submit">Ajouter ce barème</button>
  </form>

  <h3>Historique des barèmes</h3>
  <table class="data">
    <thead>
      <tr><th>En vigueur depuis</th><th class="r">% haut</th><th class="r">% bas</th></tr>
    </thead>
    <tbody>
      <?php foreach ($taux as $t): ?>
        <tr>
          <td><?= $e(date('d/m/Y', strtotime($t['date_effet']))) ?></td>
          <td class="r"><?= $pct($t['taux_haut']) ?> %</td>
          <td class="r"><?= $pct($t['taux_bas']) ?> %</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>