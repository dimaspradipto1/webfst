/**
 * Hero Slider FST — slider ringan dengan beberapa model transisi.
 * Markup: .fst-hero[data-effect][data-interval][data-speed] > .fst-hero-stage > .fst-hero-slide
 * API: el.fstHero.setEffect(name), .setInterval(ms), .setSpeed(ms), .next(), .prev(), .go(i)
 */
(function () {
    'use strict';

    var EFFECTS = ['fade', 'slide', 'slide-up', 'zoom', 'kenburns', 'blur', 'flip', 'curtain'];

    function FstHero(root) {
        this.root = root;
        this.stage = root.querySelector('.fst-hero-stage');
        this.slides = Array.prototype.slice.call(root.querySelectorAll('.fst-hero-slide'));
        this.dots = Array.prototype.slice.call(root.querySelectorAll('.fst-hero-dot'));
        this.index = Math.max(0, this.slides.findIndex(function (s) { return s.classList.contains('is-active'); }));
        this.busy = false;
        this.timer = null;
        this.hover = false;

        this.setEffect(root.getAttribute('data-effect') || 'fade');
        this.setSpeed(parseInt(root.getAttribute('data-speed'), 10) || 900);
        this.setInterval(parseInt(root.getAttribute('data-interval'), 10) || 5000);

        this.slides[this.index].classList.add('is-active');
        this.syncDots();
        this.fitRatio();
        this.bind();
        this.play();
    }

    FstHero.prototype.setEffect = function (fx) {
        this.effect = (fx === 'random' || EFFECTS.indexOf(fx) !== -1) ? fx : 'fade';
        this.root.setAttribute('data-fx', this.effect === 'random' ? 'fade' : this.effect);
    };
    FstHero.prototype.setSpeed = function (ms) {
        this.speed = Math.min(Math.max(ms, 200), 3000);
        this.root.style.setProperty('--hero-speed', this.speed + 'ms');
    };
    FstHero.prototype.setInterval = function (ms) {
        this.interval = Math.min(Math.max(ms, 2000), 20000);
        this.root.style.setProperty('--hero-interval', this.interval + 'ms');
        this.play();
    };

    // Tinggi slider mengikuti rasio gambar pertama → tidak ada ruang kosong / lompatan tinggi.
    FstHero.prototype.fitRatio = function () {
        var root = this.root;
        var img = this.slides[0] && this.slides[0].querySelector('img.fst-hero-img');
        if (!img) return;
        var apply = function () {
            if (img.naturalWidth && img.naturalHeight) {
                root.style.setProperty('--hero-ratio', img.naturalWidth + ' / ' + img.naturalHeight);
            }
        };
        if (img.complete) apply(); else img.addEventListener('load', apply, { once: true });
    };

    FstHero.prototype.syncDots = function () {
        var i = this.index;
        this.dots.forEach(function (d, k) {
            d.classList.toggle('is-active', k === i);
            d.setAttribute('aria-current', k === i ? 'true' : 'false');
            if (k === i) { d.style.animation = 'none'; void d.offsetWidth; d.style.animation = ''; }
        });
    };

    FstHero.prototype.go = function (to, dir) {
        var n = this.slides.length;
        if (this.busy || n < 2) return;
        to = (to + n) % n;
        if (to === this.index) return;
        dir = dir || (to > this.index ? 1 : -1);

        if (this.effect === 'random') {
            this.root.setAttribute('data-fx', EFFECTS[Math.floor(Math.random() * EFFECTS.length)]);
        }
        this.root.style.setProperty('--hero-d', dir);
        this.root.classList.toggle('dir-prev', dir < 0);

        var from = this.slides[this.index];
        var next = this.slides[to];
        var self = this;
        this.busy = true;

        from.classList.remove('is-active');
        from.classList.add('is-leaving');
        next.classList.add('is-active', 'is-entering');

        this.index = to;
        this.syncDots();

        setTimeout(function () {
            from.classList.remove('is-leaving');
            next.classList.remove('is-entering');
            self.busy = false;
        }, this.speed + 30);

        this.play();
    };

    FstHero.prototype.next = function () { this.go(this.index + 1, 1); };
    FstHero.prototype.prev = function () { this.go(this.index - 1, -1); };

    FstHero.prototype.play = function () {
        clearTimeout(this.timer);
        if (this.slides.length < 2 || this.hover || document.hidden) return;
        var self = this;
        this.timer = setTimeout(function () { self.next(); }, this.interval);
    };
    FstHero.prototype.pause = function () { clearTimeout(this.timer); };

    FstHero.prototype.bind = function () {
        var self = this, root = this.root;
        var prev = root.querySelector('.fst-hero-nav.prev');
        var next = root.querySelector('.fst-hero-nav.next');
        if (prev) prev.addEventListener('click', function () { self.prev(); });
        if (next) next.addEventListener('click', function () { self.next(); });
        this.dots.forEach(function (d, k) {
            d.addEventListener('click', function () { self.go(k, k > self.index ? 1 : -1); });
        });

        root.addEventListener('mouseenter', function () { self.hover = true; root.classList.add('is-paused'); self.pause(); });
        root.addEventListener('mouseleave', function () { self.hover = false; root.classList.remove('is-paused'); self.play(); });
        document.addEventListener('visibilitychange', function () { document.hidden ? self.pause() : self.play(); });

        root.setAttribute('tabindex', '0');
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') self.prev();
            if (e.key === 'ArrowRight') self.next();
        });

        // Swipe (touch) & drag (mouse) — satu handler via Pointer Events
        var startX = null, startY = 0, moved = false;
        this.stage.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            startX = e.clientX; startY = e.clientY; moved = false;
            root.classList.add('is-dragging');
        });
        window.addEventListener('pointerup', function (e) {
            if (startX === null) return;
            var dx = e.clientX - startX, dy = e.clientY - startY;
            startX = null;
            root.classList.remove('is-dragging');
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
                moved = true;
                dx < 0 ? self.next() : self.prev();
            }
        });
        // Jangan buka link banner jika pengguna sedang menggeser
        this.stage.addEventListener('click', function (e) {
            if (moved) { e.preventDefault(); moved = false; }
        }, true);
    };

    function init(scope) {
        (scope || document).querySelectorAll('.fst-hero').forEach(function (el) {
            if (!el.fstHero) el.fstHero = new FstHero(el);
        });
    }

    window.FstHero = { init: init };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { init(); });
    } else {
        init();
    }
})();
