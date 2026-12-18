<?php $title = 'Konto anlegen'; ?>
<h1>Konto anlegen</h1>
<?php if ($errors): ?>
<div class="hinweis" role="alert">
  <ul>
    <?php foreach ($errors as $fehler): ?><li><?= e($fehler) ?></li><?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>
<form method="post" action="/registrieren">
  <?= csrf_field() ?>
  <div class="feld">
    <label for="name">Name</label>
    <input id="name" name="name" required maxlength="100" value="<?= e($name) ?>" autocomplete="name">
  </div>
  <div class="feld">
    <label for="email">E-Mail</label>
    <input id="email" name="email" type="email" required maxlength="200" value="<?= e($email) ?>" autocomplete="email">
  </div>
  <div class="feld">
    <label for="password">Passwort (mindestens 10 Zeichen)</label>
    <input id="password" name="password" type="password" required minlength="10" autocomplete="new-password">
  </div>
  <button class="btn" type="submit">Konto anlegen</button>
</form>