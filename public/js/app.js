/* Small, dependency-free behaviour: mobile sidebar + Livewire toast. */
(function () {
  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('[data-sidebar-toggle]');
    if (toggle) {
      var sidebar = document.querySelector('.shell__sidebar');
      if (sidebar) {
        sidebar.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', sidebar.classList.contains('is-open') ? 'true' : 'false');
      }
    }
  });

  function toast(message) {
    if (!message) return;
    var el = document.querySelector('.toast');
    if (!el) {
      el = document.createElement('div');
      el.className = 'toast';
      el.setAttribute('role', 'status');
      document.body.appendChild(el);
    }
    el.textContent = message;
    el.classList.add('is-visible');
    window.clearTimeout(el._timer);
    el._timer = window.setTimeout(function () { el.classList.remove('is-visible'); }, 3600);
  }

  document.addEventListener('livewire:init', function () {
    if (window.Livewire && typeof window.Livewire.on === 'function') {
      window.Livewire.on('notify', function (payload) {
        toast(payload && payload.message ? payload.message : payload);
      });
    }
  });
})();
