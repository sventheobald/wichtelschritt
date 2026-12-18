<?php
$title = 'Admin: Bestellungen';
$statusText = ['pending_payment' => 'Zahlung offen', 'paid' => 'Bezahlt',
               'shipped' => 'Versendet', 'cancelled' => 'Storniert'];
?>
<h1>Bestellungen</h1>
<p><a href="/admin/bestand">Zum Bestand</a></p>
<?php if (!$orders): ?>
<p>Noch keine Bestellungen.</p>
<?php else: ?>
<div class="scroll">
<table>
  <thead><tr><th>Nr.</th><th>Datum</th><th>Kunde</th><th>Betrag</th><th>Zahlart</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= (int) $o['id'] ?></td>
      <td><?= e(format_datetime($o['created_at'])) ?></td>
      <td><?= e($o['ship_name']) ?><br><span class="klein"><?= e($o['email']) ?></span></td>
      <td><?= e(format_euro($o['total_cents'])) ?></td>
      <td><?= e(ZAHLARTEN[$o['provider']]['name'] ?? '–') ?></td>
      <td>
        <?= e($statusText[$o['status']] ?? $o['status']) ?>
        <?php if ($o['widerrufen_am']): ?><br><span class="status status--aus">Widerrufen am <?= e(format_datetime($o['widerrufen_am'])) ?></span><?php endif; ?>
        <?php if ($o['status'] === 'paid'): ?>
          <form method="post" action="/admin/bestellung/<?= (int) $o['id'] ?>/versendet">
            <?= csrf_field() ?>
            <button class="btn btn--rand" type="submit">Als versendet markieren</button>
          </form>
        <?php elseif ($o['status'] === 'pending_payment' && !(ZAHLARTEN[$o['provider']]['online'] ?? true)): ?>
          <form method="post" action="/admin/bestellung/<?= (int) $o['id'] ?>/bezahlt">
            <?= csrf_field() ?>
            <button class="btn btn--rand" type="submit">Zahlung eingegangen</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>