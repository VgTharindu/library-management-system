// ---- Sidebar collapse (icon-only <-> full) ----
const sidebar = document.getElementById('sidebar');
const toggle  = document.getElementById('sidebarToggle');
if (toggle) {
  // restore saved state
  if (localStorage.getItem('sidebar') === 'collapsed') sidebar.classList.add('collapsed');
  toggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('sidebar', sidebar.classList.contains('collapsed') ? 'collapsed' : 'full');
  });
}

// ---- Dark / Light theme switch ----
const themeBtn = document.getElementById('themeToggle');
function applyThemeIcon(){
  const t = document.documentElement.getAttribute('data-theme');
  if (themeBtn) themeBtn.innerHTML = t === 'dark'
    ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
}
applyThemeIcon();
if (themeBtn) {
  themeBtn.addEventListener('click', () => {
    const cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', cur);
    localStorage.setItem('theme', cur);
    applyThemeIcon();
  });
}