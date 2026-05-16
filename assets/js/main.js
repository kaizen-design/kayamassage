/* global kayaData */
(function () {
  'use strict';

  // ── Mobile burger ──────────────────────────────────────────
  var burger = document.getElementById('navBurger');
  var drawer = document.getElementById('navDrawer');
  if (burger && drawer) {
    burger.addEventListener('click', function () {
      var open = drawer.classList.toggle('open');
      burger.classList.toggle('open', open);
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.style.overflow = open ? 'hidden' : '';
    });
    drawer.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        drawer.classList.remove('open');
        burger.classList.remove('open');
        burger.setAttribute('aria-label', 'Open menu');
        document.body.style.overflow = '';
      });
    });
  }

  // ── Scroll reveal ──────────────────────────────────────────
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!els.length || !('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  // ── AJAX contact form ──────────────────────────────────────
  function initContactForms() {
    document.querySelectorAll('.js-contact-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();

        var btn     = form.querySelector('[type="submit"]');
        var success = form.querySelector('.js-form-success');
        var error   = form.querySelector('.js-form-error');

        btn.disabled = true;
        btn.textContent = 'Sending…';
        if (success) success.style.display = 'none';
        if (error)   error.style.display   = 'none';

        var data = new FormData(form);
        data.append('action', 'kaya_contact');
        data.append('nonce',  (typeof kayaData !== 'undefined') ? kayaData.nonce : '');

        fetch(
          (typeof kayaData !== 'undefined') ? kayaData.ajaxUrl : '/wp-admin/admin-ajax.php',
          { method: 'POST', body: data }
        )
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res.success) {
              if (success) success.style.display = 'block';
              form.reset();
            } else {
              if (error) error.style.display = 'block';
            }
          })
          .catch(function () {
            if (error) error.style.display = 'block';
          })
          .finally(function () {
            btn.disabled = false;
            btn.textContent = 'Send';
          });
      });
    });
  }

  // ── Init ───────────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    initReveal();
    initContactForms();
  });
})();
