(function () {
    var section = document.getElementById('testimonials');
    if (!section || !section.classList.contains('tst-section')) return;

    var track = document.getElementById('tstTrack');
    var dotsBox = document.getElementById('tstDots');
    var indexEl = document.getElementById('tstIndex');
    var prevBtn = document.getElementById('tstPrev');
    var nextBtn = document.getElementById('tstNext');
    var cards = track.children.length;
    var current = 0;
    var timer = null;
    var AUTOPLAY_MS = 7000;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function pad(n) { return (n < 9 ? '0' : '') + (n + 1); }

    function show(n, user) {
        current = (n + cards) % cards;
        track.style.transform = 'translateX(-' + (current * 100) + '%)';

        if (indexEl) {
            indexEl.innerHTML = '<b>' + pad(current) + '</b> / ' + (cards < 10 ? '0' + cards : cards);
        }

        if (dotsBox) {
            var dots = dotsBox.children;
            for (var i = 0; i < dots.length; i++) {
                dots[i].setAttribute('aria-current', i === current ? 'true' : 'false');
            }
        }

        if (user) restart();
    }

    function go(dir) { show(current + dir, true); }

    function restart() {
        if (reduced || cards < 2) return;
        clearInterval(timer);
        timer = setInterval(function () { show(current + 1, false); }, AUTOPLAY_MS);
    }

    if (dotsBox) {
        for (var i = 0; i < cards; i++) {
            var d = document.createElement('button');
            d.type = 'button';
            d.setAttribute('aria-label', 'Testimonial ' + (i + 1));
            (function (n) { d.addEventListener('click', function () { show(n, true); }); })(i);
            dotsBox.appendChild(d);
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { go(-1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(1); });

    section.addEventListener('mouseenter', function () { clearInterval(timer); });
    section.addEventListener('mouseleave', restart);
    section.addEventListener('focusin', function () { clearInterval(timer); });
    section.addEventListener('focusout', restart);

    section.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') go(-1);
        if (e.key === 'ArrowRight') go(1);
    });

    var startX = null;
    track.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 48) go(dx < 0 ? 1 : -1);
        startX = null;
    }, { passive: true });

    show(0, false);
    restart();
})();
