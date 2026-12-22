/* TGV - Minimal JS (fiel al mockup) */
(function () {
  // Mobile menu
  const toggle = document.getElementById('mobileMenuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  if (toggle && mobileMenu) {
    toggle.addEventListener('click', function () {
      const isOpen = !mobileMenu.classList.contains('hidden');
      mobileMenu.classList.toggle('hidden');
      toggle.setAttribute('aria-expanded', String(!isOpen));
      const icon = toggle.querySelector('.material-symbols-outlined');
      if (icon) icon.textContent = isOpen ? 'menu' : 'close';
    });

    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
        const icon = toggle.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = 'menu';
      });
    });
  }

  // Gallery tabs (mockup behavior)
  const tabs = document.querySelectorAll('.gallery-tab');
  const cards = document.querySelectorAll('#gallery-grid [data-project-category]');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      const category = tab.getAttribute('data-category');

      tabs.forEach(function (t) {
        const isSelected = t === tab;
        t.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        t.setAttribute('tabindex', isSelected ? '0' : '-1');
        if (isSelected) {
          t.classList.add('border-accent', 'text-light-on-surface', 'dark:text-dark-on-surface');
          t.classList.remove('border-transparent', 'text-light-on-surface-variant', 'dark:text-dark-on-surface-variant');
        } else {
          t.classList.remove('border-accent', 'text-light-on-surface', 'dark:text-dark-on-surface');
          t.classList.add('border-transparent', 'text-light-on-surface-variant', 'dark:text-dark-on-surface-variant');
        }
      });

      cards.forEach(function (card) {
        const cardCat = card.getAttribute('data-project-category');
        if (category === 'todos' || cardCat === category) {
          card.removeAttribute('hidden');
        } else {
          card.setAttribute('hidden', '');
        }
      });
    });
  });

  // Fake form confirmations (no real submission)
  document.querySelectorAll('form[data-fake-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const confirmationId = form.getAttribute('data-confirmation');
      const confirmation = confirmationId ? document.getElementById(confirmationId) : null;
      form.setAttribute('hidden', '');
      if (confirmation) confirmation.removeAttribute('hidden');
    });
  });

  // Simple scroll reveal
  const revealItems = document.querySelectorAll('.reveal');
  if (revealItems.length > 0) {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealItems.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      const observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

      revealItems.forEach(function (el) { observer.observe(el); });
    }
  }
})();
