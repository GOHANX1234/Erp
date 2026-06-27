'use strict';

// ── SIDEBAR ──────────────────────────────────────────────────
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
const menuBtn = document.getElementById('menuToggle');

function openSidebar() { sidebar?.classList.add('open'); overlay?.classList.add('open'); document.body.style.overflow='hidden'; }
function closeSidebar() { sidebar?.classList.remove('open'); overlay?.classList.remove('open'); document.body.style.overflow=''; }

menuBtn?.addEventListener('click', openSidebar);
overlay?.addEventListener('click', closeSidebar);

// ── MOBILE MORE PANEL ────────────────────────────────────────
const mobileMoreBtn   = document.getElementById('mobileMoreBtn');
const mobileMorePanel = document.getElementById('mobileMorePanel');
const mobilePanelSearch = document.getElementById('mobilePanelSearch');

function openMobilePanel() {
  mobileMorePanel?.classList.add('open');
  mobileMoreBtn?.setAttribute('aria-expanded', 'true');
  // focus search after transition
  setTimeout(() => mobilePanelSearch?.focus(), 50);
}

function closeMobilePanel() {
  mobileMorePanel?.classList.remove('open');
  mobileMoreBtn?.setAttribute('aria-expanded', 'false');
}

mobileMoreBtn?.addEventListener('click', e => {
  e.stopPropagation();
  mobileMorePanel?.classList.contains('open') ? closeMobilePanel() : openMobilePanel();
});

// Close when clicking outside the panel
document.addEventListener('click', e => {
  if (
    mobileMorePanel?.classList.contains('open') &&
    !mobileMorePanel.contains(e.target) &&
    e.target !== mobileMoreBtn &&
    !mobileMoreBtn?.contains(e.target)
  ) {
    closeMobilePanel();
  }
});

// Close on Escape — extend existing Escape handler
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && mobileMorePanel?.classList.contains('open')) {
    closeMobilePanel();
    mobileMoreBtn?.focus();
  }
});

// ── ACTIVE NAV ─────────────────────────────────────────────────
(function() {
  const path = window.location.pathname.replace(/\/$/, '') || '/';
  document.querySelectorAll('.nav-link[href]').forEach(link => {
    const href = link.getAttribute('href');
    if (!href) return;
    const linkPath = href.replace(/^(\.\.\/)*/, '/').replace(/\/+/g, '/');
    const pagePath = path.split('/').pop();
    const linkPage = href.split('/').pop();
    if (pagePath === linkPage && linkPage !== '') {
      link.classList.add('active');
    }
  });
})();

// ── TOAST ────────────────────────────────────────────────────
let toastContainer = null;
function getToastContainer() {
  if (!toastContainer) {
    toastContainer = document.createElement('div');
    toastContainer.id = 'toast-container';
    document.body.appendChild(toastContainer);
  }
  return toastContainer;
}
function showToast(msg, type = 'info') {
  const c = getToastContainer();
  const t = document.createElement('div');
  t.className = `toast t-${type}`;
  t.innerHTML = `<div class="toast-dot"></div><span class="toast-msg">${msg}</span>`;
  c.appendChild(t);
  setTimeout(() => { t.style.animation = 'toastOut 0.2s ease forwards'; setTimeout(() => t.remove(), 200); }, 3200);
}
const toastStyle = document.createElement('style');
toastStyle.textContent = '@keyframes toastOut{to{transform:translateX(16px);opacity:0}}';
document.head.appendChild(toastStyle);

// ── MODAL ────────────────────────────────────────────────────
function openModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.remove('open'); document.body.style.overflow = ''; }
}
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(m => m.classList.remove('open'));
    document.body.style.overflow = '';
  }
});

// ── TABS ────────────────────────────────────────────────────
function initTabs(barId) {
  const bar = document.getElementById(barId);
  if (!bar) return;
  bar.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', () => {
      bar.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const target = tab.dataset.tab;
      document.querySelectorAll(`[data-tab-panel]`).forEach(p => {
        p.style.display = p.dataset.tabPanel === target ? '' : 'none';
      });
    });
  });
}

// ── SETTINGS NAV — scroll active tab into view on mobile ─────
(function() {
  const nav   = document.getElementById('settingsNav');
  const wrap  = nav?.closest('.settings-nav-scroll');
  const active = document.getElementById('activeSettingsTab');
  if (!nav || !wrap) return;

  // Scroll the active link into view when the page loads
  function scrollActiveIntoView() {
    if (active && window.innerWidth <= 768) {
      const navLeft    = nav.getBoundingClientRect().left;
      const tabLeft    = active.getBoundingClientRect().left;
      const tabCenter  = tabLeft - navLeft + active.offsetWidth / 2;
      const scrollTo   = tabCenter - nav.offsetWidth / 2;
      nav.scrollTo({ left: Math.max(0, scrollTo), behavior: 'instant' });
    }
  }

  // Show/hide the right-fade hint as the user scrolls
  function updateFade() {
    const atEnd = nav.scrollLeft + nav.offsetWidth >= nav.scrollWidth - 2;
    wrap.classList.toggle('at-end', atEnd);
  }

  nav.addEventListener('scroll', updateFade, { passive: true });

  // Run on load
  scrollActiveIntoView();
  updateFade();
})();

// ── PILL SWITCHER ────────────────────────────────────────────
document.addEventListener('click', e => {
  const pill = e.target.closest('.pill');
  if (!pill) return;
  pill.closest('.pill-group')?.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
  pill.classList.add('active');
});

// ── COUNTER ANIMATE ──────────────────────────────────────────
function animateCounters() {
  document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseFloat(el.dataset.count);
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const isFloat = el.dataset.float === '1';
    const dur = 1200;
    const start = performance.now();
    function tick(now) {
      const p = Math.min((now - start) / dur, 1);
      const ease = 1 - Math.pow(1 - p, 3);
      const val = target * ease;
      el.textContent = prefix + (isFloat ? val.toFixed(1) : Math.round(val).toLocaleString()) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  });
}

// ── PROGRESS ANIMATE ─────────────────────────────────────────
function animateProgress() {
  document.querySelectorAll('.progress-bar[data-w]').forEach(el => {
    const w = el.dataset.w;
    el.style.width = '0%';
    setTimeout(() => { el.style.width = w; }, 100);
  });
}

// ── GSAP ENTRANCE ────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  animateCounters();
  animateProgress();

  if (typeof gsap !== 'undefined') {
    const kpis = document.querySelectorAll('.kpi');
    if (kpis.length) gsap.from(kpis, { y: 20, opacity: 0, duration: 0.5, stagger: 0.07, ease: 'power2.out', delay: 0.05 });

    const cards = document.querySelectorAll('.card:not(.kpi)');
    if (cards.length) gsap.from(cards, { y: 16, opacity: 0, duration: 0.45, stagger: 0.04, ease: 'power2.out', delay: 0.1 });

    const rows = document.querySelectorAll('table.dt tbody tr');
    if (rows.length) gsap.from(rows, { x: -8, opacity: 0, duration: 0.3, stagger: 0.03, ease: 'power1.out', delay: 0.2 });
  }
});

// ── FORM VALIDATION ──────────────────────────────────────────
document.addEventListener('submit', e => {
  const form = e.target.closest('form[data-validate]');
  if (!form) return;
  let ok = true;
  form.querySelectorAll('[required]').forEach(f => {
    if (!f.value.trim()) {
      f.style.borderColor = 'var(--red)';
      ok = false;
      setTimeout(() => f.style.borderColor = '', 2000);
    }
  });
  if (!ok) { e.preventDefault(); showToast('Please fill in all required fields', 'error'); }
});

// ── CONFIRM DELETE ────────────────────────────────────────────
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-confirm]');
  if (!btn) return;
  if (!confirm(btn.dataset.confirm)) e.preventDefault();
});

// ── COPY ─────────────────────────────────────────────────────
function copyText(text) {
  navigator.clipboard.writeText(text).then(() => showToast('Copied to clipboard', 'success'));
}
