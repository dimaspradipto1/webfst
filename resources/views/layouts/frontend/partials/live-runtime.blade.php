{{--
  Live Runtime — memungkinkan konten halaman diperbarui otomatis TANPA refresh.

  Semua timer (setTimeout/setInterval/requestAnimationFrame), event listener, observer dan
  callback Promise yang dibuat oleh skrip halaman (konten + @stack('scripts')) dicatat per "generasi".
  Saat ada data baru: generasi lama dimatikan (semua callback lamanya jadi no-op & dibersihkan),
  konten ditukar, lalu skrip halaman dijalankan ulang → animasi/slider tetap hidup.
  Skrip pustaka (Bootstrap, AOS, Swiper, Google Translate) berjalan di luar zona sehingga tidak tersentuh.
  Harus dimuat paling awal di <head>.
--}}
<script>
(function () {
  var W = window, D = document;
  var L = W.__live = { gen: 1, zone: 0, rerun: false, timers: [], rafs: [], obs: [], lis: [] };

  function wrap(fn, g) {
    if (typeof fn !== 'function') return fn;
    return function () {
      if (g !== L.gen) return; // milik generasi lama → dimatikan
      var prev = L.zone; L.zone = g;
      try { return fn.apply(this, arguments); } finally { L.zone = prev; }
    };
  }

  // ── Timer ──
  ['setTimeout', 'setInterval'].forEach(function (name) {
    var orig = W[name];
    W[name] = function (fn) {
      var g = L.zone;
      if (!g || typeof fn !== 'function') return orig.apply(W, arguments);
      var a = Array.prototype.slice.call(arguments); a[0] = wrap(fn, g);
      var id = orig.apply(W, a); L.timers.push(id); return id;
    };
  });
  if (W.requestAnimationFrame) {
    var rAF = W.requestAnimationFrame;
    W.requestAnimationFrame = function (fn) {
      var g = L.zone; if (!g) return rAF.call(W, fn);
      var id = rAF.call(W, wrap(fn, g)); L.rafs.push(id); return id;
    };
  }

  // ── Promise.then (fetch().then(...) di dalam animasi) ──
  var pThen = Promise.prototype.then;
  Promise.prototype.then = function (a, b) {
    var g = L.zone;
    return g ? pThen.call(this, wrap(a, g), wrap(b, g)) : pThen.call(this, a, b);
  };

  // ── Observer ──
  ['IntersectionObserver', 'MutationObserver', 'ResizeObserver'].forEach(function (name) {
    var O = W[name]; if (!O) return;
    var P = function (cb, opt) {
      var g = L.zone, ob = new O(g ? wrap(cb, g) : cb, opt);
      if (g) L.obs.push(ob);
      return ob;
    };
    P.prototype = O.prototype;
    W[name] = P;
  });

  // ── Event listener ──
  var ET = EventTarget.prototype, aEL = ET.addEventListener, rEL = ET.removeEventListener;
  var reg = new WeakMap(); // fn asli → daftar pembungkus
  function capOf(o) { return typeof o === 'boolean' ? o : !!(o && o.capture); }
  ET.addEventListener = function (type, fn, opt) {
    var g = L.zone;
    if (!g || !fn || (typeof fn !== 'function' && typeof fn.handleEvent !== 'function')) return aEL.call(this, type, fn, opt);
    var self = this, base = typeof fn === 'function' ? fn : function (e) { return fn.handleEvent(e); };
    // Saat skrip dijalankan ulang, DOMContentLoaded/load sudah lewat → jalankan segera
    if (L.rerun && (self === D || self === W) && ((type === 'DOMContentLoaded' && D.readyState !== 'loading') || (type === 'load' && self === W && D.readyState === 'complete'))) {
      W.setTimeout(function () { base.call(self, new Event(type)); }, 0);
      return;
    }
    var w = wrap(base, g), cap = capOf(opt);
    var list = reg.get(fn); if (!list) { list = []; reg.set(fn, list); }
    list.push({ t: self, type: type, cap: cap, w: w });
    // Listener pada elemen di dalam konten ikut terbuang saat konten ditukar; sisanya dicatat untuk dilepas
    var root = D.getElementById('frontend-live-content');
    if (!(self instanceof Node && root && root.contains(self))) L.lis.push({ t: self, type: type, cap: cap, w: w });
    return aEL.call(self, type, w, opt);
  };
  ET.removeEventListener = function (type, fn, opt) {
    var list = fn && reg.get(fn), cap = capOf(opt);
    if (list) {
      for (var i = list.length - 1; i >= 0; i--) {
        var r = list[i];
        if (r.t === this && r.type === type && r.cap === cap) { list.splice(i, 1); return rEL.call(this, type, r.w, opt); }
      }
    }
    return rEL.call(this, type, fn, opt);
  };

  L.enter = function () { L.zone = L.gen; };
  L.exit = function () { L.zone = 0; };

  // Matikan semua yang dibuat skrip halaman generasi ini
  L.teardown = function () {
    L.gen++;
    L.timers.forEach(function (id) { clearTimeout(id); });
    if (W.cancelAnimationFrame) L.rafs.forEach(function (id) { cancelAnimationFrame(id); });
    L.obs.forEach(function (o) { try { o.disconnect(); } catch (e) {} });
    L.lis.forEach(function (r) { try { rEL.call(r.t, r.type, r.w, r.cap); } catch (e) {} });
    L.timers = []; L.rafs = []; L.obs = []; L.lis = [];
  };

  // Jalankan satu skrip inline; bila gagal karena deklarasi const/let ganda → ulang di dalam blok
  function runInline(code) {
    var dup = false;
    function onErr(e) { if (/already been declared|redeclar/i.test(e.message || '')) { dup = true; e.preventDefault(); } }
    aEL.call(W, 'error', onErr, true);
    var s = D.createElement('script'); s.text = code; D.body.appendChild(s); s.remove();
    rEL.call(W, 'error', onErr, true);
    if (dup) { var s2 = D.createElement('script'); s2.text = '{\n' + code + '\n}'; D.body.appendChild(s2); s2.remove(); }
  }

  // Jalankan ulang daftar <script> (urut). Skrip src diambil teksnya lalu dijalankan sebagai inline.
  L.runScripts = function (scripts) {
    var list = [].slice.call(scripts).filter(function (s) {
      var t = (s.getAttribute('type') || '').toLowerCase();
      return !t || t === 'text/javascript' || t === 'application/javascript' || t === 'module';
    });
    L.rerun = true; L.zone = L.gen;
    var chain = Promise.resolve();
    list.forEach(function (s) {
      chain = pThen.call(chain, function () {
        L.zone = L.gen;
        if (s.src) {
          return fetch(s.src, { credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.text() : ''; })
            .then(function (code) { L.zone = L.gen; if (code) runInline(code); })
            .catch(function () {});
        }
        try { runInline(s.textContent); } catch (e) {}
      });
    });
    return pThen.call(chain, function () { L.rerun = false; L.zone = 0; }, function () { L.rerun = false; L.zone = 0; });
  };
})();
</script>
