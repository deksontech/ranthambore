(function () {
  'use strict';
  var body = document.body;

  // Mobile menu
  var toggle = document.querySelector('[data-nav-toggle]');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var hdr = document.querySelector('[data-header]');
      if (hdr) document.documentElement.style.setProperty('--hh', hdr.getBoundingClientRect().bottom + 'px');
      var open = body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && body.classList.contains('nav-open')) {
        body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  // Home: header turns solid after the hero
  var header = document.querySelector('[data-header]');
  if (header && body.classList.contains('home')) {
    var onScroll = function () { header.classList.toggle('is-solid', window.scrollY > 60); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Carousels (facilities, reviews): buttons match the carousel by name
  document.querySelectorAll('[data-carousel]').forEach(function (track) {
    var name = track.getAttribute('data-carousel');
    var step = function (dir) {
      var item = track.firstElementChild;
      var w = item ? item.getBoundingClientRect().width + 20 : 300;
      track.scrollBy({ left: dir * w, behavior: 'smooth' });
    };
    document.querySelectorAll('[data-car-prev="' + name + '"]').forEach(function (b) { b.addEventListener('click', function () { step(-1); }); });
    document.querySelectorAll('[data-car-next="' + name + '"]').forEach(function (b) { b.addEventListener('click', function () { step(1); }); });
  });

  // Offer popup: shown once per visitor, a few seconds after the page loads
  var pop = document.querySelector('[data-offer]');
  if (pop) {
    var key = 'rnc-offer-' + pop.getAttribute('data-offer');
    var seen = false;
    try { seen = localStorage.getItem(key) === '1'; } catch (e) {}
    var closePop = function () {
      pop.hidden = true;
      try { localStorage.setItem(key, '1'); } catch (e) {}
    };
    if (!seen) {
      setTimeout(function () { pop.hidden = false; var c = pop.querySelector('.offer-close'); if (c) c.focus(); }, 4000);
    }
    pop.addEventListener('click', function (e) { if (e.target === pop || e.target.closest('.offer-close')) closePop(); });
    pop.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', closePop); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !pop.hidden) closePop(); });
  }

  // Analytics events for calls, WhatsApp and enquiries (only if GA4 / Meta Pixel are configured)
  var track = function (name, params) {
    if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
    if (typeof window.fbq === 'function') window.fbq('track', name === 'generate_lead' ? 'Lead' : 'Contact', params || {});
  };
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    var href = a.getAttribute('href') || '';
    if (href.indexOf('tel:') === 0) track('click_call', { link_url: href });
    else if (href.indexOf('wa.me') > -1) track('click_whatsapp', { page: location.pathname });
  });
  document.querySelectorAll('[data-enquiry]').forEach(function (f) {
    f.addEventListener('submit', function (e) { track('generate_lead', { method: (e.submitter && e.submitter.value) || 'email' }); });
  });

  // Count-up numbers
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        cio.unobserve(en.target);
        var el = en.target, end = parseFloat(el.dataset.count), dec = parseInt(el.dataset.decimals || '0', 10), t0 = null;
        var fmt = function (v) { return dec ? v.toFixed(dec) : Math.round(v).toLocaleString('en-IN'); };
        var tick = function (ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / 1600), eased = 1 - Math.pow(1 - p, 3);
          el.textContent = fmt(end * eased);
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
      });
    }, { threshold: .4 });
    counters.forEach(function (c) { cio.observe(c); });
  }

  // Live temperature at Ranthambore (Open-Meteo, free, no key). Silent if it fails.
  var temp = document.querySelector('[data-temp]');
  if (temp && window.fetch) {
    fetch('https://api.open-meteo.com/v1/forecast?latitude=26.02&longitude=76.42&current=temperature_2m&timezone=Asia%2FKolkata')
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        if (!d || !d.current || typeof d.current.temperature_2m !== 'number') return;
        temp.textContent = Math.round(d.current.temperature_2m) + '°C in Ranthambore now';
        temp.hidden = false;
      }).catch(function () {});
  }

  // Parallax on full-width photo bands
  var bands = document.querySelectorAll('.photo-band img, .banner > img');
  if (bands.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var ticking = false;
    var para = function () {
      bands.forEach(function (img) {
        var r = img.parentElement.getBoundingClientRect();
        if (r.bottom < 0 || r.top > innerHeight) return;
        var off = (r.top + r.height / 2 - innerHeight / 2) * -0.12;
        img.style.transform = 'translate3d(0,' + off.toFixed(1) + 'px,0) scale(1.15)';
      });
      ticking = false;
    };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(para); } }, { passive: true });
    para();
  }

  // Gentle reveal on scroll
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var els = document.querySelectorAll('main .title-block, main .framed, main .stay-card, main .exp-card, main .pkg, main .pkg-mini, main .fac-card, main .place, main .rev-card, main .day-step, main .stats > div, main .post-card, main .amen-list li, main .feature-cols li, main .lede');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach(function (el) {
      if (el.closest('.lux-hero, .banner')) return;
      var r = el.getBoundingClientRect();
      if (r.top < window.innerHeight) return; // already on screen: leave as is
      el.classList.add('reveal');
      io.observe(el);
    });
  }

  // Journal post: highlight the current section in the contents list, copy-link button
  var toc = document.querySelector('[data-toc]');
  if (toc) {
    if (window.matchMedia('(max-width: 960px)').matches) toc.open = false;
    toc.querySelector('summary').addEventListener('click', function (e) {
      if (!window.matchMedia('(max-width: 960px)').matches) e.preventDefault();
    });
    var links = {};
    toc.querySelectorAll('a').forEach(function (a) { links[a.getAttribute('href').slice(1)] = a; });
    if ('IntersectionObserver' in window) {
      var tio = new IntersectionObserver(function (es) {
        es.forEach(function (en) {
          if (!en.isIntersecting) return;
          Object.keys(links).forEach(function (k) { links[k].classList.toggle('is-current', k === en.target.id); });
        });
      }, { rootMargin: '-15% 0px -70% 0px' });
      Object.keys(links).forEach(function (id) { var h = document.getElementById(id); if (h) tio.observe(h); });
    }
  }
  document.querySelectorAll('[data-copy-link]').forEach(function (b) {
    b.addEventListener('click', function () {
      var done = function () { b.textContent = 'Link copied'; setTimeout(function () { b.textContent = 'Copy link'; }, 2000); };
      if (navigator.clipboard) navigator.clipboard.writeText(b.getAttribute('data-copy-link')).then(done, function () {});
    });
  });

  // Hero drone video: plays over the slideshow. Skipped for reduced motion and data-saver;
  // the photo slideshow underneath stays as the fallback.
  var heroVideo = document.querySelector('[data-hero-video]');
  var videoOn = false;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = navigator.connection && navigator.connection.saveData;
  if (heroVideo) {
    if (reduceMotion || saveData) {
      heroVideo.remove();
    } else {
      videoOn = true;
      var toggle = document.querySelector('[data-video-toggle]');
      heroVideo.preload = 'auto';
      heroVideo.addEventListener('playing', function () {
        heroVideo.classList.add('is-playing');
        if (toggle) toggle.hidden = false;
      });
      // Drop the video only if the last source fails (a skipped mobile source also fires "error")
      var srcs = heroVideo.querySelectorAll('source');
      if (srcs.length) srcs[srcs.length - 1].addEventListener('error', function () { heroVideo.remove(); });
      var p = heroVideo.play();
      if (p && p.catch) p.catch(function () { heroVideo.classList.remove('is-playing'); });
      if (toggle) toggle.addEventListener('click', function () {
        if (heroVideo.paused) { heroVideo.play(); toggle.classList.remove('is-paused'); toggle.setAttribute('aria-label', 'Pause background video'); }
        else { heroVideo.pause(); toggle.classList.add('is-paused'); toggle.setAttribute('aria-label', 'Play background video'); }
      });
      // Save battery: pause while the hero is off screen
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (es) {
          es.forEach(function (en) {
            if (toggle && toggle.classList.contains('is-paused')) return;
            if (en.isIntersecting) heroVideo.play().catch(function () {}); else heroVideo.pause();
          });
        }).observe(heroVideo);
      }
    }
  }

  // Hero slideshow (runs only when there is no video)
  var slides = document.querySelectorAll('[data-slides] .hero-slide');
  if (!videoOn && slides.length > 1 && !reduceMotion) {
    var cur = 0;
    slides.forEach(function (s, i) { if (i > 0) { var im = s.querySelector('img'); if (im) im.loading = 'eager'; } });
    setInterval(function () {
      slides[cur].classList.remove('is-on');
      cur = (cur + 1) % slides.length;
      slides[cur].classList.add('is-on');
    }, 6000);
  }

  // Keep check-out after check-in (enquiry form and availability bars)
  document.querySelectorAll('.book-bar').forEach(function (form) {
    var ci = form.querySelector('[name=checkin]');
    var co = form.querySelector('[name=checkout]');
    ci.addEventListener('change', function () {
      if (!ci.value) return;
      var d = new Date(ci.value);
      d.setDate(d.getDate() + 1);
      var next = d.toISOString().slice(0, 10);
      co.min = next;
      if (!co.value || co.value <= ci.value) co.value = next;
    });
  });

  // Enquiry form: keep check-out after check-in
  document.querySelectorAll('[data-enquiry]').forEach(function (form) {
    var ci = form.querySelector('[name=checkin]');
    var co = form.querySelector('[name=checkout]');
    if (!ci || !co) return;
    ci.addEventListener('change', function () {
      if (!ci.value) return;
      var d = new Date(ci.value);
      d.setDate(d.getDate() + 1);
      var next = d.toISOString().slice(0, 10);
      co.min = next;
      if (!co.value || co.value <= ci.value) co.value = next;
    });
    // WhatsApp opens in a new tab so the page stays put
    form.addEventListener('submit', function (e) {
      var via = e.submitter && e.submitter.value;
      form.target = via === 'whatsapp' ? '_blank' : '';
    });
  });

  // Gallery filters
  var filterBar = document.querySelector('[data-filters]');
  if (filterBar) {
    filterBar.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      filterBar.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      var f = b.dataset.filter;
      document.querySelectorAll('[data-cat]').forEach(function (a) {
        a.hidden = !(f === 'all' || a.dataset.cat === f);
      });
    });
  }

  // Lightbox for any link with data-lightbox
  var links = Array.prototype.slice.call(document.querySelectorAll('a[data-lightbox]'));
  if (links.length) {
    var lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Photo viewer');
    lb.innerHTML = '<img alt=""><p class="lb-cap"></p>' +
      '<button class="lb-close" type="button" aria-label="Close">×</button>' +
      '<button class="lb-prev" type="button" aria-label="Previous photo">‹</button>' +
      '<button class="lb-next" type="button" aria-label="Next photo">›</button>';
    body.appendChild(lb);
    var im = lb.querySelector('img'), cap = lb.querySelector('.lb-cap'), idx = 0, last = null;
    var visible = function () { return links.filter(function (a) { return !a.hidden && !a.closest('[hidden]'); }); };
    var show = function (i) {
      var set = visible();
      idx = (i + set.length) % set.length;
      var a = set[idx];
      im.src = a.href;
      im.alt = a.querySelector('img') ? a.querySelector('img').alt : '';
      cap.textContent = im.alt;
    };
    var close = function () { lb.classList.remove('open'); body.style.overflow = ''; if (last) last.focus(); };
    links.forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        last = a;
        show(visible().indexOf(a));
        lb.classList.add('open');
        body.style.overflow = 'hidden';
        lb.querySelector('.lb-close').focus();
      });
    });
    lb.querySelector('.lb-close').addEventListener('click', close);
    lb.querySelector('.lb-prev').addEventListener('click', function () { show(idx - 1); });
    lb.querySelector('.lb-next').addEventListener('click', function () { show(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
  }
})();
