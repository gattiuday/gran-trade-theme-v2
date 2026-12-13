/* Gran Trade V2 — vanilla JS, no jQuery, everything degrades without it. */
(function () {
  "use strict";
  var cfg = window.GT_V2 || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var esc = function (v) {
    return String(v == null ? "" : v).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  };
  var store = {
    get: function (k) { try { return JSON.parse(localStorage.getItem(k) || "[]"); } catch (e) { return []; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };

  /* Mobile nav */
  var menuBtn = $("[data-gt-menu]"), nav = $("#gt-nav");
  if (menuBtn && nav) {
    menuBtn.addEventListener("click", function () {
      var open = nav.classList.toggle("gt-open");
      menuBtn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  /* Stone data islands on this page */
  var stones = {};
  $$("[data-gt-stone]").forEach(function (el) {
    try { var s = JSON.parse(el.textContent); if (s && s.id) stones[s.id] = s; } catch (e) {}
  });

  /* Saved + compare (localStorage, max 4 to compare) */
  var saved = store.get("gt_v2_saved"), compare = store.get("gt_v2_compare");
  function toggle(list, id, max) {
    var i = list.findIndex(function (s) { return s.id === id; });
    if (i >= 0) list.splice(i, 1);
    else if (stones[id]) { if (max && list.length >= max) list.shift(); list.push(stones[id]); }
    return list;
  }
  function paint() {
    $$("[data-gt-save]").forEach(function (b) {
      b.setAttribute("aria-pressed", saved.some(function (s) { return s.id === b.dataset.gtSave; }) ? "true" : "false");
    });
    $$("[data-gt-compare]").forEach(function (b) {
      b.setAttribute("aria-pressed", compare.some(function (s) { return s.id === b.dataset.gtCompare; }) ? "true" : "false");
    });
    var count = $("[data-gt-saved-count]");
    if (count) { count.textContent = saved.length; count.hidden = !saved.length; }
    var list = $("[data-gt-saved-list]");
    if (list) {
      list.innerHTML = saved.length ? saved.map(function (s) {
        return '<div class="gt-saved-item"><img src="' + esc(s.image1) + '" alt="" loading="lazy"><div><a href="' + esc(s.permalink) + '"><strong>' + esc(s.name) + "</strong></a><br><small>" +
          esc([s.categoryLabel, s.lotNumber ? "Lot " + s.lotNumber : "", s.thickness].filter(Boolean).join(" · ")) +
          '</small></div><button type="button" class="gt-textbtn" data-gt-unsave="' + esc(s.id) + '">Remove</button></div>';
      }).join("") : '<p class="gt-muted">No saved slabs yet. Tap Save on any slab.</p>';
    }
    var inquiry = $("[data-gt-saved-inquiry]");
    if (inquiry && cfg.contactUrl) {
      var names = saved.map(function (s) { return s.name + (s.lotNumber ? " · Lot " + s.lotNumber : ""); }).join("; ");
      inquiry.href = cfg.contactUrl + (names ? (cfg.contactUrl.indexOf("?") >= 0 ? "&" : "?") + "stones=" + encodeURIComponent(names) : "");
    }
    var tray = $("[data-gt-compare-tray]");
    if (tray) {
      tray.hidden = compare.length < 2;
      var label = $("[data-gt-compare-label]");
      if (label) label.textContent = compare.length + " slabs to compare";
    }
    store.set("gt_v2_saved", saved); store.set("gt_v2_compare", compare);
  }
  document.addEventListener("click", function (e) {
    var save = e.target.closest("[data-gt-save]"), cmp = e.target.closest("[data-gt-compare]"), un = e.target.closest("[data-gt-unsave]");
    if (save) { toggle(saved, save.dataset.gtSave); paint(); }
    if (cmp) { toggle(compare, cmp.dataset.gtCompare, 4); paint(); }
    if (un) { toggle(saved, un.dataset.gtUnsave); paint(); }
  });

  var drawer = $("[data-gt-drawer]"), scrim = $("[data-gt-scrim]");
  function setDrawer(open) { if (drawer) drawer.hidden = !open; if (scrim) scrim.hidden = !open; }
  var openSaved = $("[data-gt-open-saved]");
  if (openSaved) openSaved.addEventListener("click", function () { paint(); setDrawer(true); });
  $$("[data-gt-close-drawer]").forEach(function (b) { b.addEventListener("click", function () { setDrawer(false); }); });
  if (scrim) scrim.addEventListener("click", function () { setDrawer(false); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") setDrawer(false); });

  var dialog = $("[data-gt-compare-dialog]");
  var cmpOpen = $("[data-gt-compare-open]"), cmpClear = $("[data-gt-compare-clear]"), cmpClose = $("[data-gt-compare-close]");
  if (cmpClear) cmpClear.addEventListener("click", function () { compare = []; paint(); });
  if (cmpClose && dialog) cmpClose.addEventListener("click", function () { dialog.close(); });
  if (cmpOpen && dialog) cmpOpen.addEventListener("click", function () {
    var rows = [["Family", "categoryLabel"], ["GT number", "gtNumber"], ["Lot", "lotNumber"], ["Thickness", "thickness"], ["Size", "size"], ["Finish", "finish"], ["Origin", "origin"]];
    var html = '<table class="gt-compare-table"><tr><th></th>' + compare.map(function (s) {
      return '<th><img src="' + esc(s.image1) + '" alt=""><br><a href="' + esc(s.permalink) + '">' + esc(s.name) + "</a></th>";
    }).join("") + "</tr>" + rows.map(function (r) {
      return "<tr><th>" + r[0] + "</th>" + compare.map(function (s) { return "<td>" + esc(s[r[1]] || "—") + "</td>"; }).join("") + "</tr>";
    }).join("") + "</table>";
    $("[data-gt-compare-body]").innerHTML = html;
    if (dialog.showModal) dialog.showModal(); else dialog.setAttribute("open", "");
  });

  /* Gallery */
  $$("[data-gt-gallery-thumb]").forEach(function (b) {
    b.addEventListener("click", function () {
      var main = $("[data-gt-gallery-main]");
      if (main) main.src = b.dataset.gtGalleryThumb;
      $$("[data-gt-gallery-thumb]").forEach(function (x) { x.setAttribute("aria-pressed", x === b ? "true" : "false"); });
    });
  });

  /* Inquiry: AJAX when JS is on, admin-post fallback stays in the markup */
  var form = $("[data-gt-inquiry]");
  if (form && cfg.ajaxUrl && window.fetch) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var status = $("[data-gt-inquiry-status]"), btn = form.querySelector("button[type=submit]");
      var data = new FormData(form);
      data.delete("gt_nojs");
      if (btn) btn.disabled = true;
      fetch(cfg.ajaxUrl, { method: "POST", body: data, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (status) { status.hidden = false; status.textContent = (j.data && j.data.message) || "Thank you."; }
          if (j.success) form.reset();
        })
        .catch(function () { if (status) { status.hidden = false; status.textContent = "Could not send just now. Please call the yard."; } })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  }

  /* Stone assistant: code loads only on first open, never on page load. */
  var aiOpen = $("[data-gt-ai-open]");
  if (aiOpen) aiOpen.addEventListener("click", function () {
    if (window.GT_AI) { window.GT_AI.toggle(); return; }
    if (!cfg.aiScript || aiOpen.dataset.gtLoading) return;
    aiOpen.dataset.gtLoading = "1";
    var el = document.createElement("script");
    el.src = cfg.aiScript; el.defer = true;
    el.onload = function () { if (window.GT_AI) window.GT_AI.open(); };
    document.head.appendChild(el);
  });

  paint();
})();
