<?php declare(strict_types=1); ?>
<?php if ($activePoll['joined']): ?>
  <div class="pin">
    <a class="btn" href="/voting/<?= $activePoll['id'] ?>">Wróć do sali <svg class="icon"><use href="#i-arrow"/></svg></a>
  </div>
<?php elseif ($activePoll['eligible']): ?>
  <form class="pin" action="/voting/<?= $activePoll['id'] ?>/join" method="post">
    <input type="hidden" name="csrf_token" value="<?= $votingToken ?>">
    <label class="pin__label" for="pin">Kod sesji</label>
    <div class="pin__row">
      <input class="pin__input mono" id="pin" name="pin" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required placeholder="••••••" aria-describedby="pin-help pin-error">
      <button class="btn" type="submit">Wejdź do sali<svg class="icon"><use href="#i-arrow"/></svg></button>
    </div>
    <p class="pin__help" id="pin-help">6-cyfrowy kod poda przewodniczący posiedzenia.</p>
    <p class="pin__error" id="pin-error" role="alert" hidden>Kod ma 6 cyfr. Sprawdź go z przewodniczącym.</p>
  </form>
<?php else: ?>
  <p>W tym głosowaniu uczestniczą osoby z kontem utworzonym przed jego otwarciem.</p>
<?php endif; ?>
