<?php

$e   = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$num = fn($v, $d = 2) => number_format((float) $v, $d, ',', ' ');

$totHa = $totRecette = $totGasoil = 0;
?>
<div class="card">
  <h2>Interventions par jour</h2>

  <?php if (empty($lignes)): ?>
    <p>Aucune intervention enregistrée.</p>
  <?php else: ?>
    <style>
      table.data { width:100%; border-collapse:collapse; }
      table.data th, table.data td { padding:.55rem .75rem; border-bottom:1px solid var(--border); text-align:left; }
      table.data thead th { background:var(--head); }
      table.data .r { text-align:right; font-variant-numeric:tabular-nums; }
      table.data tfoot td { font-weight:700; border-top:2px solid var(--border); }
      table.data tbody tr:hover { background:var(--head); }
    </style>

    <table class="data">
      <thead>
        <tr>
          <th>Date</th>
          <th>Tracteur</th>
          <th>Chauffeur</th>
          <th class="r">Hectares</th>
          <th class="r">Recette</th>
          <th class="r">Gasoil</th>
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