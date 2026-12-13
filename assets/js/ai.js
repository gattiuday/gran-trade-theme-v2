/* Gran Trade stone assistant — loaded on first open only. */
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
  /* Stone assistant */
  var aiPanel = $("[data-gt-ai-panel]"), aiOpen = $("[data-gt-ai-open]"), aiClose = $("[data-gt-ai-close]"),
      aiForm = $("[data-gt-ai-form]"), aiLog = $("[data-gt-ai-log]");
  function setAi(open) {
    if (aiPanel) aiPanel.hidden = !open;
    if (aiOpen) aiOpen.setAttribute("aria-expanded", open ? "true" : "false");
    if (open) { var q = $("#gt-ai-q"); if (q) q.focus(); }
  }
  if (aiClose) aiClose.addEventListener("click", function () { setAi(false); });
  function ask(question) {
    if (!aiLog || !cfg.ajaxUrl) return;
    aiLog.insertAdjacentHTML("beforeend", '<div class="gt-ai-msg gt-ai-msg-user">' + esc(question) + "</div>");
    var data = new FormData();
    data.append("action", "gt_v2_ai_ask"); data.append("nonce", cfg.aiNonce || ""); data.append("question", question);
    fetch(cfg.ajaxUrl, { method: "POST", body: data, credentials: "same-origin" })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j.success) throw new Error((j.data && j.data.message) || "Please try again.");
        var html = '<div class="gt-ai-msg">' + esc(j.data.answer) + (j.data.stones || []).map(function (s) {
          return '<a class="gt-ai-stone" href="' + esc(s.permalink) + '"><img src="' + esc(s.image1) + '" alt="" loading="lazy"><span><strong>' + esc(s.name) + "</strong><br><small>" +
            esc([s.categoryLabel, s.lotNumber ? "Lot " + s.lotNumber : "", s.thickness, s.finish].filter(Boolean).join(" · ")) + "</small></span></a>";
        }).join("") + "</div>";
        aiLog.insertAdjacentHTML("beforeend", html);
        aiLog.lastElementChild.scrollIntoView({ block: "nearest" });
      })
      .catch(function (err) {
        aiLog.insertAdjacentHTML("beforeend", '<div class="gt-ai-msg">' + esc(err.message || "Assistant unavailable — browse Collections or call the yard.") + "</div>");
      });
  }
  if (aiForm) aiForm.addEventListener("submit", function (e) {
    e.preventDefault();
    var q = $("#gt-ai-q");
    if (q && q.value.trim()) { ask(q.value.trim()); q.value = ""; }
  });
  $$("[data-gt-ai-suggest]").forEach(function (b) { b.addEventListener("click", function () { ask(b.textContent.trim()); }); });

  window.GT_AI = {
    open: function () { setAi(true); },
    toggle: function () { setAi(aiPanel && aiPanel.hidden); }
  };
})();
