(() => {
  try {
    const saved = localStorage.getItem('theme');
    const resolved = (saved === 'light' || saved === 'dark')
      ? saved
      : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.dataset.theme = resolved;
  } catch (e) {}
})();