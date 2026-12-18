<?php $title = 'Admin: Bestand'; ?>
<h1>Bestand</h1>
<p><a href="/admin">Zu den Bestellungen</a></p>
<div class="scroll">
<table>
  <thead><tr><th>Produkt</th><th>Größe</th><th>Art.-Nr.</th><th>Bestand</th></tr></thead>
  <tbody>
  <?php foreach ($variants as $v): ?>
    <tr>
      <td><?= e($v['name']) ?></td>
      <td><?= e($v['size']) ?></td>
      <td class="klein"><?= e($v['sku']) ?></td>
      <td>
        <form method="post" action="/admin/bestand">
          <?= csrf_field() ?>
          <input type="hidden" name="variant_id" value="<?= (int) $v['id'] ?>">
          <label class="sr" for="stock-<?= (int) $v['id'] ?>">Bestand</label>
          <input id="stock-<?= (int) $v['id'] ?>" type="number" name="stock" min="0" max="999" value="<?= (int) $v['stock'] ?>">
          <button type="submit">Speichern</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>