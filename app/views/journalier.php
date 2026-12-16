<?php

$e   = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$num = fn($v, $d = 2) => number_format((float) $v, $d, ',', ' ');

$totHa = $totRecette = $totGasoil = 0;
?>
<div class="card">
  <h2>Interventions par jour</h2>

  <form method="get" action="/" class="inline">
    <label>Date
      <input type="date" name="date" value="<?= $e($date ?? '') ?>">
    </label>
    <button type="submit">Filtrer</button>
    <?php if ($date): ?><a href="/">Tout afficher</a><?php endif; ?>
  </form>

  <?php if (empty($lignes)): ?>
    <p>Aucune intervention<?= $date ? ' le ' . $e(date('d/m/Y', strtotime($date))) : '' ?>.</p>
  <?php else: ?>
    <table class="data">
      <thead>
        <tr>
          <th>Date</th><th>Tracteur</th><th>Chauffeur</th>
          <th class="r">Hectares</th><th class="r">Recette</th><th class="r">Gasoil</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l):
          $totHa      += $l['hectares'];
          $totRecette += $l['recette'];
          $totGasoil  += $l['gasoil'];
        ?>
          <tr>
            <td><?= $e(date('d/m/Y', strtotime($l['date_jour']))) ?></td>
            <td><?= $e($l['immatriculation']) ?></td>
            <td><?= $e($l['chauffeur']) ?></td>
            <td class="r"><?= $num($l['hectares'], 1) ?></td>
            <td class="r"><?= $num($l['recette']) ?></td>
            <td class="r"><?= $num($l['gasoil']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3">Total</td>
          <td class="r"><?= $num($totHa, 1) ?></td>
          <td class="r"><?= $num($totRecette) ?></td>
          <td class="r"><?= $num($totGasoil) ?></td>
        </tr>
      </tfoot>
    </table>
  <?php endif; ?>
</div>