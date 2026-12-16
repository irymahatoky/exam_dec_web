<?php

$e   = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$num = fn($v, $d = 2) => number_format((float) $v, $d, ',', ' ');

$totRecette = $totGasoil = $totBenefice = 0;
?>
<div class="card">
  <h2>Bénéfice total par jour</h2>

  <?php if (empty($lignes)): ?>
    <p>Aucune donnée.</p>
  <?php else: ?>
    <table class="data">
      <thead>
        <tr>
          <th>Date</th>
          <th class="r">Recette</th>
          <th class="r">Gasoil</th>
          <th class="r">Bénéfice</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l):
          $totRecette  += $l['recette'];
          $totGasoil   += $l['gasoil'];
          $totBenefice += $l['benefice'];
        ?>
          <tr>
            <td><?= $e(date('d/m/Y', strtotime($l['date_jour']))) ?></td>
            <td class="r"><?= $num($l['recette']) ?></td>
            <td class="r"><?= $num($l['gasoil']) ?></td>
            <td class="r <?= $l['benefice'] >= 0 ? 'pos' : 'neg' ?>"><?= $num($l['benefice']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td>Total</td>
          <td class="r"><?= $num($totRecette) ?></td>
          <td class="r"><?= $num($totGasoil) ?></td>
          <td class="r"><?= $num($totBenefice) ?></td>
        </tr>
      </tfoot>
    </table>
  <?php endif; ?>
</div>