const toggles = document.querySelectorAll('.theme-toggle');

const setTheme = (theme) => {
  document.body.classList.remove('light', 'dark');
  document.body.classList.add(theme);

  // mettre à jour tous les boutons
  toggles.forEach(t => {
    t.checked = (theme === 'light');
  });

  localStorage.setItem('theme', theme);
};

document.addEventListener('DOMContentLoaded', () => {
  const savedTheme = localStorage.getItem('theme') || 'dark';
  setTheme(savedTheme);

  // écouter les changements sur chaque bouton
  toggles.forEach(toggle => {
    toggle.addEventListener('change', () => {
      const newTheme = toggle.checked ? 'light' : 'dark';
      setTheme(newTheme);
    });
  });
});

