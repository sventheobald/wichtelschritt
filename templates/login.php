<?php $title = 'Anmelden'; ?>
<h1>Anmelden</h1>
<?php if ($error): ?>
<div class="hinweis" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="/anmelden">
  <?= csrf_field() ?>
  <div class="feld">
    <label for="email">E-Mail</label>
    <input id="email" name="email" type="email" required maxlength="200" value="<?= e($email) ?>" autocomplete="email">
  </div>
  <div class="feld">
    <label for="password">Passwort</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
  </div>
  <button class="btn" type="submit">Anmelden</button>
</form>
<p class="klein">Noch kein Konto? <a href="/registrieren">Konto anlegen</a></p>