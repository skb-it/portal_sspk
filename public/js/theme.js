const storageKey = 'theme';
const themeButtons = document.querySelectorAll('[data-theme-set]');
const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');

function getSavedTheme() {
  try {
    const theme = localStorage.getItem(storageKey);
    return theme === 'light' || theme === 'dark' ? theme : null;
  } catch (e) {
    return null;
  }
}

function getEffectiveTheme(preference) {
  if (preference === 'light' || preference === 'dark') {
    return preference;
  }
  return colorSchemeQuery.matches ? 'dark' : 'light';
}

function syncThemeControls() {
  const saved = getSavedTheme();
  const activeMode = saved ?? 'system';

  themeButtons.forEach((btn) => {
    const isSelected = btn.dataset.themeSet === activeMode;
    btn.setAttribute('aria-pressed', String(isSelected));
  });
}

function applyThemePreference(preference) {
  try {
    if (preference === 'light' || preference === 'dark') {
      localStorage.setItem(storageKey, preference);
    } else {
      localStorage.removeItem(storageKey);
    }
  } catch (e) {
    // Brak dostępu do localStorage — motyw działa nadal w ramach bieżącej karty
  }

  document.documentElement.dataset.theme = getEffectiveTheme(preference);
  syncThemeControls();
}

themeButtons.forEach((btn) => {
  btn.addEventListener('click', () => {
    const chosen = btn.dataset.themeSet;
    if (chosen === 'light' || chosen === 'dark' || chosen === 'system') {
      applyThemePreference(chosen);
    }
  });
});

colorSchemeQuery.addEventListener('change', () => {
  if (getSavedTheme() === null) {
    document.documentElement.dataset.theme = getEffectiveTheme('system');
    syncThemeControls();
  }
});

syncThemeControls();