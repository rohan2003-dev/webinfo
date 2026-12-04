
(() => {
  'use strict';

  const burger  = document.getElementById('wi-burger');
  const nav     = document.getElementById('wi-nav');
  const items   = Array.from(document.querySelectorAll('.wi-has-mega'));
  const desktop = window.matchMedia('(min-width: 981px)');
  let closeTimer;

  if (!nav || !items.length) return;

  const triggerOf = (item) => item.querySelector('.wi-nav__trigger');

  function openItem(item) {
    clearTimeout(closeTimer);
    items.forEach((i) => { if (i !== item) closeItem(i); });
    item.classList.add('is-open');
    triggerOf(item).setAttribute('aria-expanded', 'true');
  }

  function closeItem(item) {
    item.classList.remove('is-open');
    triggerOf(item).setAttribute('aria-expanded', 'false');
  }

  const closeAll = () => items.forEach(closeItem);

  items.forEach((item) => {
    // Desktop: open on hover. Small delay on leave so the pointer can cross gaps.
    item.addEventListener('mouseenter', () => { if (desktop.matches) openItem(item); });
    item.addEventListener('mouseleave', () => {
      if (!desktop.matches) return;
      closeTimer = setTimeout(() => closeItem(item), 180);
    });

    // Keyboard / touch: click opens on desktop, toggles as accordion on mobile
    triggerOf(item).addEventListener('click', (e) => {
      e.stopPropagation();
      if (desktop.matches) {
        openItem(item);
      } else {
        item.classList.contains('is-open') ? closeItem(item) : openItem(item);
      }
    });
  });

  // ── Mobile drawer ──
  function setDrawer(open) {
    nav.classList.toggle('is-open', open);
    burger.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    document.body.style.overflow = open ? 'hidden' : '';
    if (!open) closeAll();
  }

  burger?.addEventListener('click', () => setDrawer(!nav.classList.contains('is-open')));

  // Close drawer after tapping a link
  nav.querySelectorAll('a').forEach((a) =>
    a.addEventListener('click', () => { closeAll(); if (!desktop.matches) setDrawer(false); })
  );

  // Outside click closes desktop panels
  document.addEventListener('click', (e) => {
    if (desktop.matches && !e.target.closest('.wi-has-mega')) closeAll();
  });

  // Escape closes everything and returns focus to the trigger
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const open = items.find((i) => i.classList.contains('is-open'));
    closeAll();
    if (nav.classList.contains('is-open')) setDrawer(false);
    if (open) triggerOf(open).focus();
  });

  // Reset state when crossing the desktop/mobile breakpoint
  desktop.addEventListener('change', () => setDrawer(false));
})();