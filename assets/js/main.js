

document.addEventListener('DOMContentLoaded', () => {

  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach((el, i) => {
      el.style.transitionDelay = (i % 6) * 60 + 'ms';
      io.observe(el);
    });
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  document.querySelectorAll('.ledger-track').forEach(track => {
    track.innerHTML += track.innerHTML;
  });

  document.querySelectorAll('.tilt-wrap').forEach(wrap => {
    const card = wrap.querySelector('.tilt-card');
    if (!card) return;
    wrap.addEventListener('mousemove', (e) => {
      const rect = wrap.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      card.style.transform = `rotateY(${x * 14}deg) rotateX(${-y * 14}deg)`;
    });
    wrap.addEventListener('mouseleave', () => {
      card.style.transform = 'rotateY(0deg) rotateX(0deg)';
    });
  });

  const menuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
  }

  const sidebarBtn = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('appSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  if (sidebarBtn && sidebar) {
    const openSidebar = () => { sidebar.classList.remove('-translate-x-full'); overlay?.classList.remove('hidden'); };
    const closeSidebar = () => { sidebar.classList.add('-translate-x-full'); overlay?.classList.add('hidden'); };
    sidebarBtn.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);
  }

  document.querySelectorAll('[data-dropdown-toggle]').forEach(btn => {
    const target = document.getElementById(btn.getAttribute('data-dropdown-toggle'));
    if (!target) return;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      target.classList.toggle('hidden');
    });
  });
  document.addEventListener('click', () => {
    document.querySelectorAll('[data-dropdown-panel]').forEach(p => p.classList.add('hidden'));
  });

  document.querySelectorAll('[data-counter]').forEach(el => {
    const target = parseInt(el.getAttribute('data-counter'), 10) || 0;
    let start = 0;
    const duration = 1200;
    const startTime = performance.now();
    function tick(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target).toLocaleString('fr-FR');
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString('fr-FR');
    }
    requestAnimationFrame(tick);
  });

  window.avadelToast = function (message, type = 'success') {
    const colors = {
      success: 'bg-emerald-600',
      error: 'bg-red-600',
      info: 'bg-[--ink-800]',
    };
    const el = document.createElement('div');
    el.className = `fixed bottom-6 right-6 z-[999] ${colors[type] || colors.info} text-white px-5 py-3.5 rounded-xl shadow-2xl text-sm font-medium flex items-center gap-2 animate-[fadeIn_.3s_ease]`;
    el.style.animation = 'none';
    el.innerHTML = message;
    document.body.appendChild(el);
    requestAnimationFrame(() => {
      el.style.transition = 'transform .3s ease, opacity .3s ease';
      el.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(10px)';
      setTimeout(() => el.remove(), 350);
    }, 3500);
  };

  if ('serviceWorker' in navigator) {
    const swPath = (window.AVADEL_BASE_URL || '') + '/sw.js';
    navigator.serviceWorker.register(swPath).catch(() => {});
  }

  initInstallBanner();
});

function initInstallBanner() {
  const STORAGE_KEY = 'avadel_install_dismissed_at';
  const COOLDOWN_MS = 14 * 24 * 60 * 60 * 1000;

  const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
  if (isStandalone) return;

  const dismissedAt = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
  if (dismissedAt && (Date.now() - dismissedAt) < COOLDOWN_MS) return;

  const ua = navigator.userAgent || '';
  const isIOS = /iphone|ipad|ipod/i.test(ua);
  const isSafari = isIOS && /safari/i.test(ua) && !/crios|fxios/i.test(ua);

  let deferredPrompt = null;
  let banner = null;

  function buildBanner(mode) {
    const el = document.createElement('div');
    el.className = 'install-banner';
    el.setAttribute('role', 'dialog');
    el.setAttribute('aria-label', "Installer l'application Avadel");

    const logoSrc = (window.AVADEL_BASE_URL || '') + '/assets/img/logo.jpg';

    if (mode === 'ios') {
      el.innerHTML = `
        <div class="ib-icon"><img src="${logoSrc}" alt=""></div>
        <div class="ib-body">
          <div class="ib-title">Installer Avadel sur votre iPhone</div>
          <div class="ib-sub">Accédez à vos diplômes certifiés en un tap, même hors connexion.</div>
          <div class="ib-steps">
            <div class="ib-step">1. Appuyez sur <b>Partager</b></div>
            <div class="ib-step">2. <b>Sur l'écran d'accueil</b></div>
          </div>
        </div>
        <button type="button" class="ib-close" aria-label="Fermer">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>`;
    } else {
      el.innerHTML = `
        <div class="ib-icon"><img src="${logoSrc}" alt=""></div>
        <div class="ib-body">
          <div class="ib-title">Installer l'application Avadel</div>
          <div class="ib-sub">Certification, vérification et attestations toujours à portée de main.</div>
          <div class="ib-actions">
            <button type="button" class="ib-install">Installer maintenant</button>
            <button type="button" class="ib-later">Plus tard</button>
          </div>
        </div>
        <button type="button" class="ib-close" aria-label="Fermer">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>`;
    }
    return el;
  }

  function showBanner(mode) {
    if (banner) return;
    banner = buildBanner(mode);
    document.body.appendChild(banner);
    requestAnimationFrame(() => requestAnimationFrame(() => banner.classList.add('is-visible')));

    function dismiss() {
      banner.classList.remove('is-visible');
      localStorage.setItem(STORAGE_KEY, String(Date.now()));
      setTimeout(() => { banner?.remove(); banner = null; }, 550);
    }

    banner.querySelector('.ib-close')?.addEventListener('click', dismiss);
    banner.querySelector('.ib-later')?.addEventListener('click', dismiss);
    banner.querySelector('.ib-install')?.addEventListener('click', async () => {
      if (!deferredPrompt) { dismiss(); return; }
      deferredPrompt.prompt();
      const choice = await deferredPrompt.userChoice;
      deferredPrompt = null;
      if (choice.outcome === 'accepted') { banner?.remove(); banner = null; }
      else dismiss();
    });
  }

  if (isSafari) {
    setTimeout(() => showBanner('ios'), 2600);
    return;
  }

  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    setTimeout(() => showBanner('default'), 1800);
  });

  window.addEventListener('appinstalled', () => {
    localStorage.setItem(STORAGE_KEY, String(Date.now()));
    banner?.remove();
    banner = null;
  });
}
