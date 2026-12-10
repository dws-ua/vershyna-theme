/* =========================================================
   ВЕРШИНА — спільні скрипти
   ========================================================= */
(function () {
  // Sticky header shadow
  const top = document.querySelector('.site-top');
  if (top) {
    const onScroll = () => top.classList.toggle('is-scrolled', window.scrollY > 8);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Reveal on scroll
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          io.unobserve(e.target);
        }
      });
    },
    { rootMargin: '-40px 0px -40px 0px', threshold: 0.05 }
  );
  document.querySelectorAll('[data-reveal]').forEach((el) => io.observe(el));

  // Language switch (косметичне)
  document.querySelectorAll('.lang-switch').forEach((sw) => {
    sw.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn) return;
      sw.querySelectorAll('button').forEach((b) => b.classList.toggle('is-active', b === btn));
    });
  });

  // ===== Маскот-компаньйон: моргає, реагує на скрол =====
  const companion = document.querySelector('.mascot-companion');
  if (companion) {
    const bubble = companion.querySelector('.bubble');
    const msgs = [
      'Привіт! 👋',
      'Тільки вгору!',
      'Маєте питання?',
      'Записатись на зустріч →',
      'Класно, що ти тут!',
    ];
    let idx = 0;
    // періодичне підморгування фразою
    setInterval(() => {
      if (document.hidden) return;
      idx = (idx + 1) % msgs.length;
      if (bubble) bubble.textContent = msgs[idx];
      companion.classList.add('has-msg');
      setTimeout(() => companion.classList.remove('has-msg'), 3200);
    }, 9000);

    // спочатку привітати через 2 секунди
    setTimeout(() => {
      if (bubble) bubble.textContent = msgs[0];
      companion.classList.add('has-msg');
      setTimeout(() => companion.classList.remove('has-msg'), 3000);
    }, 1800);

    // клік -> прокрутити до контактів
    companion.addEventListener('click', () => {
      const target = document.querySelector('#contact') || document.querySelector('#form');
      if (target) {
        if (target.tagName === 'A') {
          window.location.href = target.getAttribute('href');
        } else {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });

    // ховається коли біля футера
    const foot = document.querySelector('.site-foot');
    if (foot) {
      const fio = new IntersectionObserver(
        (entries) => {
          entries.forEach((e) => {
            companion.style.opacity = e.isIntersecting ? '0' : '1';
            companion.style.pointerEvents = e.isIntersecting ? 'none' : 'auto';
          });
        },
        { threshold: 0.05 }
      );
      fio.observe(foot);
    }
  }

  // ===== Hero parallax mascot =====
  const heroMascot = document.querySelector('[data-hero-mascot]');
  if (heroMascot) {
    let raf = null;
    const onScroll = () => {
      if (raf) return;
      raf = requestAnimationFrame(() => {
        const y = Math.min(window.scrollY, 600);
        heroMascot.style.transform = `translate3d(0, ${y * 0.18}px, 0) rotate(${y * 0.02}deg)`;
        raf = null;
      });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // ===== Accordion =====
  document.querySelectorAll('[data-accordion]').forEach((acc) => {
    const head = acc.querySelector('[data-accordion-head]');
    if (!head) return;
    head.addEventListener('click', () => {
      acc.classList.toggle('is-open');
    });
  });
  // ===== Мобільне меню =====
  const toggle = document.querySelector('.nav-toggle');
  if (toggle) {
    const close = () => { document.documentElement.classList.remove('nav-open'); toggle.setAttribute('aria-expanded', 'false'); };
    toggle.addEventListener('click', () => {
      const open = document.documentElement.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.querySelectorAll('.mobile-nav a').forEach((a) => a.addEventListener('click', close));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  }

  // ===== Форми запису: надсилаються на сайт (заявка зберігається + лист адміністратору) =====
  const cfg = window.VRSH || {};
  document.querySelectorAll('form[data-form]').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      const btn = f.querySelector('button[type="submit"]');
      const orig = btn ? btn.innerHTML : '';
      const fields = [];
      f.querySelectorAll('.field').forEach((fld) => {
        const lbl = fld.querySelector('label');
        const inp = fld.querySelector('input, select, textarea');
        if (inp) fields.push([lbl ? lbl.textContent.trim() : (inp.placeholder || 'Поле'), inp.value.trim()]);
      });
      const data = new FormData();
      data.append('action', 'vrsh_lead');
      data.append('page', document.title);
      data.append('hp', (f.querySelector('input[name="website"]') || {}).value || '');
      data.append('fields', JSON.stringify(fields));
      if (btn) { btn.disabled = true; btn.textContent = 'Надсилаємо…'; }
      fetch(cfg.ajax || '/wp-admin/admin-ajax.php', { method: 'POST', body: data, credentials: 'same-origin' })
        .then((r) => r.json())
        .then((res) => {
          if (!res || !res.success) throw new Error('fail');
          if (btn) btn.innerHTML = '✓ Дякуємо! Ми зв\'яжемося з вами';
          f.reset();
          setTimeout(() => { if (btn) { btn.innerHTML = orig; btn.disabled = false; } }, 5000);
        })
        .catch(() => {
          if (btn) { btn.innerHTML = 'Не вдалося надіслати. Зателефонуйте: +38 063 563 00 30'; btn.disabled = false; }
          setTimeout(() => { if (btn) btn.innerHTML = orig; }, 6000);
        });
    });
  });

})();
