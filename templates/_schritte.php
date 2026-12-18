<?php
// Fortschrittsanzeige im Kaufablauf. Erwartet $schritt (1 bis 4).
$namen = ['Warenkorb', 'Adresse', 'Zahlung', 'Fertig'];
?>
<ol class="schritte" aria-label="Bestellschritte">
  <?php foreach ($namen as $i => $name): $nr = $i + 1; ?>
  <li class="<?= $nr < $schritt ? 'schritte--fertig' : ($nr === $schritt ? 'schritte--jetzt' : '') ?>"<?= $nr === $schritt ? ' aria-current="step"' : '' ?>>
    <span class="schritte__punkt"><?= $nr < $schritt ? '✓' : $nr ?></span><?= e($name) ?>
  </li>
  <?php endforeach; ?>
</ol>
