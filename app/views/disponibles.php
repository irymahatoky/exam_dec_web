<?php

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div class="card">
  <h2>Tracteurs disponibles</h2>

  <form method="get" action="/disponibles" class="inline">
    <label>
      Date
      <input type="date" name="date" value="<?= $e($date) ?>" required>
    </label>
    <button type="submit">Afficher</button>
  </form>

  <?php if (!empty($erreur)): ?>
    <p class="neg"><?= $e($erreur) ?></p>
  <?php elseif (empty($tracteurs)): ?>
    <p>Aucun tracteur disponible le <?= $e(date('d/m/Y', strtotime($date))) ?>.</p>
  <?php else: ?>
    <p>
      <?= count($tracteurs) ?> tracteur(s) disponible(s) le
      <strong><?= $e(date('d/m/Y', strtotime($date))) ?></strong>
    </p>
    <table class="data">
      <thead>
        <tr>
          <th>#</th>
          <th>Immatriculation</th>
          <th class="r">Versement minimum</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tracteurs as $t): ?>
          <tr>
            <td><?= $e($t['id']) ?></td>
            <td><?= $e($t['immatriculation']) ?></td>
            <td class="r"><?= number_format((float) $t['versement_minimum'], 2, ',', ' ') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>