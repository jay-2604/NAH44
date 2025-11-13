// js/script.js

document.addEventListener('DOMContentLoaded', function () {
  // Navbar scroll effect - adjusted selector to match your markup.
  const navbar = document.querySelector('.nah-navbar');
  const toggleNavbar = () => {
    if (!navbar) return;
    if (window.scrollY > 50) navbar.classList.add('navbar-scrolled');
    else navbar.classList.remove('navbar-scrolled');
  };
  toggleNavbar();
  window.addEventListener('scroll', toggleNavbar);

  // Bootstrap carousel control (pause on hover)
  const carouselEl = document.querySelector('#carouselVideoControls');
  if (carouselEl) {
    const carousel = new bootstrap.Carousel(carouselEl, {
      interval: 8000,
      ride: 'carousel',
      pause: false
    });

    carouselEl.addEventListener('mouseenter', () => carousel.pause());
    carouselEl.addEventListener('mouseleave', () => carousel.cycle());
  }

  // Submenu behaviour: open right-side submenu on hover (desktop) and on click (mobile)
  (function setupSubmenus() {
    const isTouch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
    const submenuTriggers = document.querySelectorAll('.has-submenu');

    function closeAllExcept(except) {
      document.querySelectorAll('.submenu-panel.open').forEach(panel => {
        if (panel !== except) {
          panel.classList.remove('open');
          panel.setAttribute('aria-hidden', 'true');
          const parentTrigger = panel.closest('li')?.querySelector('.has-submenu');
          if (parentTrigger) parentTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    function openPanel(panel, trigger) {
      if (!panel) return;
      // position correction: ensure it doesn't go outside viewport on right edge
      panel.classList.add('open');
      panel.setAttribute('aria-hidden', 'false');
      trigger.setAttribute('aria-expanded', 'true');

      // reposition if overflow on right
      const rect = panel.getBoundingClientRect();
      const overflowRight = rect.right - window.innerWidth;
      if (overflowRight > 10) {
        // move panel to left side of parent if there's not enough space
        panel.style.left = 'auto';
        panel.style.right = '100%';
      } else {
        panel.style.left = '100%';
        panel.style.right = 'auto';
      }
    }

    function hidePanel(panel, trigger) {
      if (!panel) return;
      panel.classList.remove('open');
      panel.setAttribute('aria-hidden', 'true');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      // reset inline positioning to default
      panel.style.right = '';
      panel.style.left = '';
    }

    submenuTriggers.forEach(trigger => {
      const submenuId = trigger.getAttribute('data-submenu-id');
      const panel = document.getElementById(submenuId);

      // Desktop hover/focus behaviour
      trigger.addEventListener('mouseenter', (e) => {
        if (isTouch) return;
        closeAllExcept(panel);
        openPanel(panel, trigger);
      });
      // also open when parent <li> hovered, so moving to panel keeps it open
      if (panel) {
        panel.addEventListener('mouseenter', () => {
          openPanel(panel, trigger);
        });
      }

      // hide on mouseleave from parent <li> area
      const parentLi = trigger.closest('li');
      if (parentLi) {
        parentLi.addEventListener('mouseleave', () => {
          if (isTouch) return;
          hidePanel(panel, trigger);
        });
      }

      // keyboard accessibility: open on focus, close on blur
      trigger.addEventListener('focus', () => {
        closeAllExcept(panel);
        openPanel(panel, trigger);
      });
      trigger.addEventListener('blur', () => {
        // slight delay to allow focusing into submenu links
        setTimeout(() => {
          const activeInside = panel && panel.contains(document.activeElement);
          if (!activeInside) hidePanel(panel, trigger);
        }, 120);
      });

      // Mobile / touch: toggle on click
      trigger.addEventListener('click', (ev) => {
        // prevent the dropdown from navigating (this anchor is for toggling submenu)
        ev.preventDefault();
        ev.stopPropagation();

        if (panel.classList.contains('open')) {
          hidePanel(panel, trigger);
        } else {
          closeAllExcept(panel);
          openPanel(panel, trigger);
        }
      });
    });

    // close panels when clicking elsewhere
    document.addEventListener('click', (ev) => {
      const isInside = !!ev.target.closest('.submenu-panel') || !!ev.target.closest('.has-submenu');
      if (!isInside) closeAllExcept(null);
    });

    // close on Escape
    document.addEventListener('keydown', (ev) => {
      if (ev.key === 'Escape') closeAllExcept(null);
    });
  })();

  // feature bullets (from your previous script)
  document.querySelectorAll('.feature-bullet .bullet-head').forEach(btn => {
    btn.addEventListener('click', () => {
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', !expanded);
      const body = btn.parentElement.querySelector('.bullet-body');
      if (body) body.style.display = expanded ? 'none' : 'block';
    });
  });

  // Animated counters (unchanged)
  (function () {
    const els = document.querySelectorAll('.counter');
    if (!els.length) return;

    const easeOut = t => 1 - Math.pow(1 - t, 4);

    function formatNumber(n, opts) {
      const {decimals = 0, format = 'plain'} = opts;
      const fixed = decimals ? n.toFixed(decimals) : Math.round(n).toString();
      if (format === 'comma') {
        const parts = fixed.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return parts.join('.');
      }
      return fixed;
    }

    function animate(el) {
      const to = parseFloat(el.dataset.to || '0');
      const dur = parseInt(el.dataset.duration || '1500', 10);
      const decimals = parseInt(el.dataset.decimals || '0', 10);
      const suffix = el.dataset.suffix || '';
      const format = el.dataset.format || 'plain';

      const start = performance.now();
      function tick(now) {
        const p = Math.min(1, (now - start) / dur);
        const val = easeOut(p) * to;
        el.textContent = formatNumber(val, {decimals, format}) + suffix;
        if (p < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    }

    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          animate(e.target);
          io.unobserve(e.target);
        }
      });
    }, {threshold: 0.4});

    els.forEach(el => io.observe(el));
  })();

  // Franchise video play overlay (unchanged)
  (function () {
    const wrap = document.querySelector('.franchise-section');
    if (!wrap) return;
    const video = wrap.querySelector('#franchiseVideo');
    const btn = wrap.querySelector('.video-play');
    if (!video || !btn) return;

    const play = () => {
      video.muted = true; // keep autoplay-friendly
      video.playsInline = true;
      video.play().catch(()=>{});
      btn.style.display = 'none';
    };
    btn.addEventListener('click', play);
    video.addEventListener('click', () => {
      if (video.paused) play();
      else { video.pause(); btn.style.display = ''; }
    });
  })();

});

(function () {
  'use strict';

  // updateRow: update row total when quantity changes
  if (typeof window.updateRow === 'undefined') {
    window.updateRow = function (selectEl) {
      try {
        var row = selectEl.closest('.cart-row');
        var price = parseFloat(row.getAttribute('data-price')) || 0;
        var qty = parseInt(selectEl.value, 10) || 1;
        var newTotal = price * qty;
        var target = row.querySelector('.row-total-num');
        if (target) target.textContent = newTotal.toFixed(0);
        if (typeof window.recalcTotals === 'function') window.recalcTotals();
      } catch (e) {
        console.error('updateRow error', e);
      }
    };
  } else {
    console.info('window.updateRow already defined — leaving existing function intact.');
  }

  // removeRow: remove product row from cart
  if (typeof window.removeRow === 'undefined') {
    window.removeRow = function (el) {
      try {
        var row = el.closest('.cart-row');
        if (!row) return;
        row.parentNode.removeChild(row);
        if (typeof window.recalcTotals === 'function') window.recalcTotals();
      } catch (e) {
        console.error('removeRow error', e);
      }
    };
  } else {
    console.info('window.removeRow already defined — leaving existing function intact.');
  }

  // recalcTotals: recompute subtotal and grand total
  if (typeof window.recalcTotals === 'undefined') {
    window.recalcTotals = function () {
      try {
        var rows = document.querySelectorAll('.cart-row');
        var subtotal = 0;
        rows.forEach(function (r) {
          var price = parseFloat(r.getAttribute('data-price')) || 0;
          var qtyEl = r.querySelector('.qty-select') || r.querySelector('select');
          var qty = qtyEl ? (parseInt(qtyEl.value, 10) || 1) : 1;
          subtotal += price * qty;
        });
        var subtotalEl = document.getElementById('subtotal');
        var grandEl = document.getElementById('grandtotal');
        if (subtotalEl) subtotalEl.textContent = subtotal.toFixed(0);
        if (grandEl) grandEl.textContent = subtotal.toFixed(0);
        // If cart empty, show empty row
        if (rows.length === 0) {
          var cb = document.getElementById('cart-body');
          if (cb) cb.innerHTML = '<tr><td colspan="4" style="padding:40px 0; text-align:center; color:#9ca3af;">Your cart is empty</td></tr>';
        }
      } catch (e) {
        console.error('recalcTotals error', e);
      }
    };
  } else {
    console.info('window.recalcTotals already defined — leaving existing function intact.');
  }

  // checkoutNow: placeholder action (you can replace with real flow)
  if (typeof window.checkoutNow === 'undefined') {
    window.checkoutNow = function () {
      try {
        var grand = parseFloat((document.getElementById('grandtotal') || { textContent: '0' }).textContent) || 0;
        if (grand <= 0) {
          alert('Your cart is empty.');
          return;
        }
        // Frontend-only behaviour: change this to navigate to your checkout page
        alert('Proceed to checkout — total ₹' + grand.toFixed(0));
        // Example redirect:
        // window.location.href = 'checkout.html';
      } catch (e) {
        console.error('checkoutNow error', e);
      }
    };
  } else {
    console.info('window.checkoutNow already defined — leaving existing function intact.');
  }

  // Initialize totals on DOM ready. If your recalcTotals already exists, this won't overwrite it.
  document.addEventListener('DOMContentLoaded', function () {
    try {
      if (typeof window.recalcTotals === 'function') window.recalcTotals();

      // For better progressive enhancement: attach listeners to qty selects and remove icons
      // only if those elements exist and don't use inline handlers.
      // This won't remove or conflict with existing inline onchange/onClick attributes.
      var selects = document.querySelectorAll('.qty-select');
      selects.forEach(function (sel) {
        // if site uses inline onchange, this will simply add an extra listener (harmless)
        sel.addEventListener('change', function () {
          if (typeof window.updateRow === 'function') window.updateRow(sel);
        });
      });

      var trashIcons = document.querySelectorAll('.trash');
      trashIcons.forEach(function (t) {
        t.addEventListener('click', function () {
          if (typeof window.removeRow === 'function') window.removeRow(t);
        });
      });
    } catch (e) {
      console.error('cart init error', e);
    }
  });

})(); // end IIFE

/* === park-tag helpers — append to bottom of js/script.js === */
(function () {
  'use strict';

  // openPlayDemo: called by play overlay in park-tag.php
  if (typeof window.openPlayDemo === 'undefined') {
    window.openPlayDemo = function () {
      try {
        // Simple default action — replace with modal/video logic if you want
        if (window.bootstrap && document.getElementById('parkPlayModal')) {
          // If you later add a Bootstrap modal with id="parkPlayModal", this will open it.
          var modalEl = document.getElementById('parkPlayModal');
          var m = new bootstrap.Modal(modalEl);
          m.show();
          return;
        }
        // Fallback: quick informational toast/alert
        // (alert is simple; replace with nicer UI if desired)
        alert('Demo: scan the QR or play demo video (replace this alert with your modal).');
      } catch (e) {
        console.error('openPlayDemo error', e);
      }
    };
  } else {
    console.info('openPlayDemo already exists — leaving intact.');
  }

  // initAnnotations: keep annotation placements stable (useful after images load/resize)
  if (typeof window.initAnnotations === 'undefined') {
    window.initAnnotations = function () {
      try {
        var wrap = document.querySelector('.phone-wrap, .phone-wrap, .park-visual, .phone-wrap');
        if (!wrap) return;
        // If you want to compute arrow/line endpoints dynamically, add logic here.
        // For now we'll ensure annotations recalc on resize by forcing a small repaint.
        function align() {
          // trivial repaint to avoid visual shifts
          wrap.style.willChange = 'transform';
          window.requestAnimationFrame(function () {
            wrap.style.willChange = '';
          });
        }
        window.addEventListener('resize', align);
        // run once
        align();
      } catch (e) {
        console.error('initAnnotations error', e);
      }
    };
  } else {
    console.info('initAnnotations already exists — leaving intact.');
  }

  // reveal-on-scroll: simple fade-up for .feature-card and .testi-card
  if (typeof window.initRevealOnScroll === 'undefined') {
    window.initRevealOnScroll = function () {
      try {
        var selector = '.feature-card, .testi-card, .park-card, .large-photo, .stack-photos, .info-card';
        var items = Array.prototype.slice.call(document.querySelectorAll(selector));
        if (!items.length) return;

        items.forEach(function (it) {
          it.classList.add('reveal-init');
        });

        var observer = new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('reveal-visible');
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.12 });

        items.forEach(function (it) { observer.observe(it); });

        // Inject minimal CSS if not present (safe and scoped)
        if (!document.getElementById('park-reveal-styles')) {
          var css = '\
            .reveal-init { opacity: 0; transform: translateY(16px); transition: opacity 520ms ease, transform 520ms cubic-bezier(.2,.9,.2,1); }\
            .reveal-visible { opacity: 1 !important; transform: translateY(0) !important; }\
          ';
          var style = document.createElement('style');
          style.id = 'park-reveal-styles';
          style.appendChild(document.createTextNode(css));
          document.head.appendChild(style);
        }
      } catch (e) {
        console.error('initRevealOnScroll error', e);
      }
    };
  } else {
    console.info('initRevealOnScroll already exists — leaving intact.');
  }

  // Auto-wire play overlay if present (handles inline or non-inline markup)
  function wirePlayButtons() {
    try {
      // Elements using class .play-overlay or data-play-demo
      var playEls = document.querySelectorAll('.play-overlay, [data-play-demo]');
      Array.prototype.forEach.call(playEls, function (el) {
        if (el.__park_play_wired) return;
        el.addEventListener('click', function (ev) {
          ev.preventDefault();
          if (typeof window.openPlayDemo === 'function') window.openPlayDemo();
        });
        el.__park_play_wired = true;
      });
    } catch (e) {
      console.error('wirePlayButtons error', e);
    }
  }

  // Run initialisers on DOM ready (safe to call even if already called elsewhere)
  document.addEventListener('DOMContentLoaded', function () {
    try {
      if (typeof window.initAnnotations === 'function') window.initAnnotations();
      if (typeof window.initRevealOnScroll === 'function') window.initRevealOnScroll();
      wirePlayButtons();
    } catch (e) {
      console.error('park-tag init error', e);
    }
  });

})();

