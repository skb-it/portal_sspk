<aside class="ai-panel" aria-label="Asystent AI">
  <div class="ai-panel__head">
    <h2><svg class="icon ai-glyph"><use href="#i-sparkle"/></svg>Asystent</h2>
    <span class="badge">Podgląd</span>
    <span class="ai-status"><span class="dot dot--success"></span>Lokalnie · llama3.1:8b</span>
    <button class="icon-btn" type="button" data-ai-close aria-label="Zamknij asystenta"><svg class="icon"><use href="#i-x"/></svg></button>
  </div>
  <p class="ai-panel__context">Kontekst: <strong><?= htmlspecialchars($pageTitle ?? 'Portal') ?></strong></p>
  <div class="ai-panel__body">
    <div class="ai-suggest">
      <button type="button">Podsumuj mój tydzień</button>
      <button type="button">Co jest po terminie?</button>
      <button type="button">Streść uchwałę budżetową</button>
    </div>
    <div class="ai-msg ai-msg--user">Co mam dziś do zrobienia?</div>
    <div class="ai-msg ai-msg--bot">
      <p>Trzy sprawy na dziś:</p>
      <ul>
        <?php if (!empty($activePoll)): ?>
          <li>Trwa głosowanie „<?= htmlspecialchars($activePoll['title']) ?>”. <a class="ai-cite" href="/voting">Wejdź do sali</a></li>
        <?php else: ?>
          <li>Sprawdź ostatnie wyniki w <a class="ai-cite" href="/voting">archiwum głosowań</a>.</li>
        <?php endif; ?>
        <li>Faktura za catering jest po terminie od 24 października.<span class="ai-cite">Zadanie</span></li>
        <li>2 prośby o dostęp czekają dłużej niż 3 dni.<span class="ai-cite">Komisja</span></li>
      </ul>
    </div>
  </div>
  <div class="ai-panel__composer">
    <div class="ai-composer">
      <textarea name="ai_prompt" rows="2" placeholder="Zapytaj o uchwały, zadania, rezerwacje…" aria-label="Pytanie do asystenta"></textarea>
      <button class="btn btn--primary btn--sm" type="button" data-ai-send aria-label="Wyślij"><svg class="icon"><use href="#i-send"/></svg></button>
    </div>
    <p class="ai-note"><svg class="icon"><use href="#i-lock"/></svg>Działa lokalnie, dane nie opuszczają serwera uczelni.</p>
  </div>
</aside>
