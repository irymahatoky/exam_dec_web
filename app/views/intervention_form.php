<?php

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$o = fn($k, $d = '') => $old[$k] ?? $d;
?>
<div class="card">
  <h2>Nouvelle intervention</h2>

  <?php if ($ok): ?><p class="pos">✔ Intervention enregistrée.</p><?php endif; ?>
  <?php if ($erreur): ?><p class="neg"><?= $e($erreur) ?></p><?php endif; ?>

  <form method="post" action="/intervention" class="grid">
    <label>Tracteur
      <select name="id_tracteur" required>
        <option value="">— choisir —</option>
        <?php foreach ($tracteurs as $t): ?>
          <option value="<?= $e($t['id']) ?>" <?= (int) $o('id_tracteur') === (int) $t['id'] ? 'selected' : '' ?>>
            <?= $e($t['immatriculation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Chauffeur
      <select name="id_chauffeur" required>
        <option value="">— choisir —</option>
        <?php foreach ($chauffeurs as $c): ?>
          <option value="<?= $e($c['id']) ?>" <?= (int) $o('id_chauffeur') === (int) $c['id'] ? 'selected' : '' ?>>
            <?= $e($c['nom']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Parcelle
      <select name="id_parcelle" required>
        <option value="">— choisir —</option>
        <?php foreach ($parcelles as $p): ?>
          <option value="<?= $e($p['id']) ?>" <?= (int) $o('id_parcelle') === (int) $p['id'] ? 'selected' : '' ?>>
            <?= $e($p['nom']) ?> — <?= $e($p['client']) ?> (<?= $e($p['surface_ha']) ?> ha)
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Début
      <input type="datetime-local" name="debut" value="<?= $e($o('debut')) ?>" required>
    </label>

    <label>Fin
      <input type="datetime-local" name="fin" value="<?= $e($o('fin')) ?>" required>
    </label>

    <label>Recette (prix facturé)
      <input type="number" name="recette" step="0.01" min="0" value="<?= $e($o('recette')) ?>" required>
    </label>

    <label>Gasoil consommé (montant)
      <input type="number" name="carburant" step="0.01" min="0" value="<?= $e($o('carburant')) ?>" required>
    </label>

    <button type="submit">Enregistrer</button>
  </form>
</div>