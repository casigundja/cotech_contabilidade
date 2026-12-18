const menuButton = document.querySelector('[data-menu]');
const mainNav = document.getElementById('main-nav');
function closeMenu() {
  mainNav?.classList.remove('open');
  menuButton?.setAttribute('aria-expanded', 'false');
  document.querySelectorAll('.nav-item-dropdown.open-dropdown').forEach(d => d.classList.remove('open-dropdown'));
}
menuButton?.addEventListener('click', () => {
  const open = mainNav.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(open));
});
mainNav?.querySelectorAll('a:not(.dropdown-trigger)').forEach(link => link.addEventListener('click', closeMenu));
document.querySelectorAll('.dropdown-trigger').forEach(trigger => {
  trigger.addEventListener('click', (e) => {
    if (window.innerWidth <= 991) {
      e.preventDefault();
      const parent = trigger.closest('.nav-item-dropdown');
      document.querySelectorAll('.nav-item-dropdown.open-dropdown').forEach(d => {
        if (d !== parent) d.classList.remove('open-dropdown');
      });
      const isOpen = parent?.classList.toggle('open-dropdown');
      trigger.setAttribute('aria-expanded', String(Boolean(isOpen)));
    }
  });
});
document.addEventListener('keydown', event => { if (event.key === 'Escape' && mainNav?.classList.contains('open')) { closeMenu(); menuButton.focus(); } });
document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => { if (!confirm(form.dataset.confirm)) event.preventDefault(); }));

if (document.body.classList.contains('public-site')) {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('revealed'); observer.unobserve(entry.target); } }), { threshold: .08 });
    document.querySelectorAll('[data-reveal]').forEach(element => { element.classList.add('reveal-ready'); observer.observe(element); });
    reducedMotion.addEventListener('change', event => { if (event.matches) document.querySelectorAll('.reveal-ready').forEach(element => element.classList.add('revealed')); });
  }
  const tabs = [...document.querySelectorAll('[data-step]')];
  function activateTab(tab) {
    tabs.forEach(item => { const active = item === tab; item.classList.toggle('selected', active); item.setAttribute('aria-selected', String(active)); item.tabIndex = active ? 0 : -1; document.getElementById(item.getAttribute('aria-controls')).hidden = !active; });
  }
  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab));
    tab.addEventListener('keydown', event => {
      let next;
      if (event.key === 'ArrowDown' || event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      if (event.key === 'Home') next = 0;
      if (event.key === 'End') next = tabs.length - 1;
      if (next !== undefined) { event.preventDefault(); activateTab(tabs[next]); tabs[next].focus(); }
    });
  });
  const header = document.querySelector('.header');
  const progress = document.querySelector('.scroll-progress');
  let scheduled = false;
  function refreshScroll() { const max = document.documentElement.scrollHeight - innerHeight; if (progress) progress.style.width = `${max > 0 ? scrollY / max * 100 : 0}%`; header?.classList.toggle('scrolled', scrollY > 20); scheduled = false; }
  addEventListener('scroll', () => { if (!scheduled) { scheduled = true; requestAnimationFrame(refreshScroll); } }, { passive: true });
  addEventListener('resize', refreshScroll, { passive: true });
  refreshScroll();
}

// Máscaras de telefone e CPF/CNPJ + consulta automática BrasilAPI
document.querySelectorAll('input[data-mask="phone"]').forEach(input => {
  input.addEventListener('input', () => {
    const d = input.value.replace(/\D/g, '').slice(0, 11);
    if (d.length > 10) input.value = d.replace(/^(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
    else if (d.length > 6) input.value = d.replace(/^(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    else if (d.length > 2) input.value = d.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
  });
});

document.querySelectorAll('input[data-mask="cpfcnpj"]').forEach(input => {
  let lastQueried = '';
  input.addEventListener('input', () => {
    const d = input.value.replace(/\D/g, '').slice(0, 14);
    if (d.length <= 11) {
      input.value = d
        .replace(/^(\d{3})(\d)/, '$1.$2')
        .replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
        .replace(/\.(\d{3})(\d)/, '.$1-$2');
    } else {
      input.value = d
        .replace(/^(\d{2})(\d)/, '$1.$2')
        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
        .replace(/\.(\d{3})(\d)/, '.$1/$2')
        .replace(/(\d{4})(\d)/, '$1-$2');
    }
    if (input.hasAttribute('data-cnpj-lookup') && d.length === 14 && d !== lastQueried) {
      lastQueried = d;
      const statusEl = document.getElementById('cnpj-status');
      if (statusEl) statusEl.textContent = 'Consultando CNPJ...';
      fetch('https://brasilapi.com.br/api/cnpj/v1/' + d)
        .then(r => (r.ok ? r.json() : null))
        .then(info => {
          if (!info) {
            if (statusEl) statusEl.textContent = 'CNPJ não localizado automaticamente. Preencha os dados manualmente.';
            return;
          }
          const companyInput = document.getElementById('company');
          const cityInput = document.getElementById('city');
          if (companyInput && !companyInput.value && (info.razao_social || info.nome_fantasia)) {
            companyInput.value = info.nome_fantasia || info.razao_social;
          }
          if (cityInput && !cityInput.value && info.municipio) {
            cityInput.value = info.municipio + (info.uf ? ' - ' + info.uf : '');
          }
          if (statusEl) statusEl.textContent = 'Dados da empresa preenchidos automaticamente.';
        })
        .catch(() => {
          if (statusEl) statusEl.textContent = '';
        });
    }
  });
});

// Aviso discreto de Cookies Essenciais e LGPD (Lei 13.709/2018)
if (document.body.classList.contains('public-site') && !localStorage.getItem('cotech_lgpd_ack')) {
  const bar = document.createElement('div');
  bar.setAttribute('role', 'region');
  bar.setAttribute('aria-label', 'Aviso de privacidade e cookies');
  bar.style.cssText = 'position:fixed;left:16px;bottom:16px;z-index:45;max-width:420px;background:#0f172a;color:#e2e8f0;padding:14px 16px;border-radius:12px;box-shadow:0 12px 32px rgba(15,23,42,.28);font-size:12.5px;line-height:1.5;border:1px solid rgba(255,255,255,.12)';
  bar.innerHTML = '<div style="margin-bottom:10px">Utilizamos apenas cookies essenciais para segurança e funcionamento dos formulários, em conformidade com a <strong>LGPD</strong>. Consulte nossa <a href="/pagina/privacidade" style="color:#00dfc4;text-decoration:underline">Política de Privacidade</a> e <a href="/pagina/termos-de-uso" style="color:#00dfc4;text-decoration:underline">Termos de Uso</a>.</div><button type="button" id="cotech-lgpd-ok" style="padding:7px 14px;font-size:12px;border-radius:999px;background:#00dfc4;color:#0f172a;border:0;font-weight:700;cursor:pointer">Entendi</button>';
  document.body.appendChild(bar);
  bar.querySelector('#cotech-lgpd-ok')?.addEventListener('click', () => {
    localStorage.setItem('cotech_lgpd_ack', '1');
    bar.remove();
  });
}
