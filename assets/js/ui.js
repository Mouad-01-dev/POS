/* assets/js/ui.js — Sellio « papier thermique »
   Horloge, compteurs, graphiques, bip de scan, clignotement,
   impression de ticket, raccourcis clavier et menu mobile.
   Aucune dépendance. */
(function () {
  'use strict';

  if (window.__sellioUI) return;
  window.__sellioUI = true;

  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {}

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

  /* ---------- Nombres ---------- */
  function formatNumber(value, decimals) {
    var d = Math.max(0, Math.min(4, parseInt(decimals || 0, 10)));
    try {
      return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: d,
        maximumFractionDigits: d
      }).format(value);
    } catch (e) {
      return Number(value).toFixed(d);
    }
  }

  /* ---------- Horloge à secondes ---------- */
  function initClocks() {
    var clocks = $$('[data-clock], #horloge');
    if (!clocks.length) return;

    var dates = $$('[data-date]');

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
      var d = new Date();
      var time = pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
      clocks.forEach(function (el) { el.textContent = time; });
    }

    function writeDate() {
      if (!dates.length) return;
      var d = new Date();
      var value = pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear();
      dates.forEach(function (el) { el.textContent = value; });
    }

    tick();
    writeDate();
    window.setInterval(tick, 1000);
  }

  /* ---------- Compteurs animés ---------- */
  function initCounters(root) {
    var items = $$('[data-count]', root);
    if (!items.length) return;

    items.forEach(function (el) {
      if (el.dataset.countDone === '1') return;

      var target = parseFloat(String(el.dataset.count || '').replace(',', '.'));
      if (!isFinite(target)) return;

      var decimals = parseInt(el.dataset.decimals || '0', 10);
      var prefix = el.dataset.prefix || '';
      var suffix = el.dataset.suffix || '';
      var duration = parseInt(el.dataset.duration || '600', 10);

      function set(value) {
        el.textContent = prefix + formatNumber(value, decimals) + suffix;
      }

      if (reduceMotion || duration <= 0) {
        set(target);
        el.dataset.countDone = '1';
        return;
      }

      var start = null;
      var from = 0;

      function frame(now) {
        if (start === null) start = now;
        var p = Math.min(1, (now - start) / duration);
        var eased = 1 - Math.pow(1 - p, 3);
        set(from + (target - from) * eased);
        if (p < 1) {
          window.requestAnimationFrame(frame);
        } else {
          set(target);
          el.dataset.countDone = '1';
        }
      }

      set(0);
      window.requestAnimationFrame(frame);
    });
  }

  /* ---------- Barres de graphique ---------- */
  function revealCharts(root) {
    var charts = $$('.chart', root);
    charts.forEach(function (chart, index) {
      if (chart.classList.contains('is-in')) return;
      if (reduceMotion) { chart.classList.add('is-in'); return; }
      window.setTimeout(function () { chart.classList.add('is-in'); }, 120 + index * 90);
    });
  }

  /* ---------- Bip du scanner ---------- */
  var audioCtx = null;

  function beep() {
    try {
      var Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return;
      if (!audioCtx) audioCtx = new Ctx();
      if (audioCtx.state === 'suspended') audioCtx.resume();

      var t = audioCtx.currentTime;
      var osc = audioCtx.createOscillator();
      var gain = audioCtx.createGain();

      osc.type = 'square';
      osc.frequency.setValueAtTime(1180, t);
      osc.frequency.setValueAtTime(1560, t + 0.045);

      gain.gain.setValueAtTime(0.0001, t);
      gain.gain.exponentialRampToValueAtTime(0.09, t + 0.006);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.1);

      osc.connect(gain);
      gain.connect(audioCtx.destination);
      osc.start(t);
      osc.stop(t + 0.11);
    } catch (e) {}
  }

  /* ---------- Clignotement d'une ligne ---------- */
  function blink(el, className) {
    if (!el) return;
    var cls = className || 'clignote';
    el.classList.remove(cls);
    void el.offsetWidth;
    el.classList.add(cls);
    window.setTimeout(function () { el.classList.remove(cls); }, 700);
  }

  /* ---------- Impression d'un ticket ---------- */
  function printTicket(el) {
    if (!el) return;
    var lines = $$('[data-print-line]', el);
    lines.forEach(function (line, i) {
      line.style.setProperty('--i', String(i));
    });
    el.classList.remove('is-printing');
    void el.offsetWidth;
    el.classList.add('is-printing');
  }

  /* ---------- Raccourcis clavier (F2, F9…) ---------- */
  function initShortcuts() {
    document.addEventListener('keydown', function (e) {
      var tag = (e.target && e.target.tagName) || '';
      if (/^(INPUT|TEXTAREA|SELECT)$/.test(tag)) {
        if (e.key !== 'Escape' && !/^F\d{1,2}$/.test(e.key)) return;
      }
      if (e.key === 'Escape') {
        closeSidebar();
        return;
      }
      if (!/^F\d{1,2}$/.test(e.key)) return;
      var trigger = $('[data-shortcut="' + e.key + '"]');
      if (!trigger) return;
      e.preventDefault();
      trigger.click();
    });
  }

  /* ---------- Menu mobile ---------- */
  function closeSidebar() {
    document.body.classList.remove('sidebar-open');
    var toggle = $('#sidebarToggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  }

  function initSidebar() {
    var toggle = $('#sidebarToggle');
    var overlay = $('#sidebarOverlay');
    var sidebar = $('#appSidebar');

    if (toggle) {
      toggle.addEventListener('click', function () {
        var open = document.body.classList.toggle('sidebar-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    if (overlay) overlay.addEventListener('click', closeSidebar);

    if (sidebar) {
      sidebar.addEventListener('click', function (e) {
        var link = e.target && e.target.closest ? e.target.closest('a') : null;
        if (link) closeSidebar();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeSidebar();
    });
  }

  /* ---------- Démarrage ---------- */
  function boot() {
    initClocks();
    initCounters();
    revealCharts();
    initSidebar();
    initShortcuts();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  /* API partagée */
  window.Sellio = {
    beep: beep,
    blink: blink,
    printTicket: printTicket,
    revealCharts: revealCharts,
    initCounters: initCounters,
    formatNumber: formatNumber,
    closeSidebar: closeSidebar
  };
})();
