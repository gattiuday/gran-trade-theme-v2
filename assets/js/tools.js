/* Gran Trade slab calculator — loaded only when the tools section is used.
   Area and whole-slab estimate only; never a price. */
(function () {
  "use strict";
  var form = document.querySelector("[data-gt-calc]");
  if (!form || form.dataset.gtReady) return;
  form.dataset.gtReady = "1";
  var out = form.querySelector("[data-gt-calc-out]");
  function num(name) {
    var el = form.querySelector('[name="' + name + '"]'); // "length" is not a control on form.elements
    var v = el ? parseFloat(el.value) : 0;
    return isFinite(v) && v > 0 ? v : 0;
  }
  function paint() {
    var length = num("length"), width = num("width");
    if (!length || !width) {
      out.innerHTML = "<strong>—</strong><span>Square feet, waste included</span>";
      return;
    }
    var pieces = Math.max(1, Math.round(num("pieces") || 1));
    var waste = Math.min(100, num("waste"));
    var sqft = (length * width / 144) * pieces * (1 + waste / 100);
    var html = "<strong>" + sqft.toFixed(1) + " sq ft</strong><span>" +
      pieces + (pieces === 1 ? " piece" : " pieces") + " · " + waste + "% waste included</span>";
    var slabL = num("slabLength"), slabW = num("slabWidth");
    if (slabL && slabW) {
      var slabSqft = slabL * slabW / 144;
      var slabs = Math.max(1, Math.ceil(sqft / slabSqft));
      html += "<small>About " + slabs + (slabs === 1 ? " whole slab" : " whole slabs") +
        " at " + slabSqft.toFixed(1) + " sq ft each. Layout and veins decide the final count — confirm with the yard.</small>";
    }
    out.innerHTML = html;
  }
  form.addEventListener("input", paint);
  form.addEventListener("submit", function (e) { e.preventDefault(); paint(); });
  paint();
})();
