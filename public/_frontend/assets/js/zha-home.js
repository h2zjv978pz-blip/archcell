(function () {
    if (!('IntersectionObserver' in window)) {
        document.querySelectorAll('.zha-reveal, .zha-reveal-zoom').forEach(function (el) {
            el.classList.add('in-view');
        });
        return;
    }

    var revealObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });

    document.querySelectorAll('.zha-reveal, .zha-reveal-zoom').forEach(function (el) {
        revealObserver.observe(el);
    });

    // Count-up animation for the stats section
    var counters = document.querySelectorAll('.zha-home .counter');
    if (counters.length) {
        var animateCounter = function (el) {
            var target = parseInt(el.textContent.replace(/[^0-9]/g, ''), 10) || 0;
            var duration = 1400;
            var start = null;

            var step = function (timestamp) {
                if (!start) start = timestamp;
                var progress = Math.min((timestamp - start) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = target;
                }
            };

            requestAnimationFrame(step);
        };

        var counterObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        counters.forEach(function (el) {
            counterObserver.observe(el);
        });
    }

    // Smooth scroll for in-page anchors
    document.querySelectorAll('.zha-home a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId.length < 2) return;

            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Floating "View / Play" cursor over project tiles
    var workBoxes = document.querySelectorAll('.zha-home .work-box');
    if (workBoxes.length && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var cursor = document.createElement('div');
        cursor.className = 'zha-cursor';
        document.body.appendChild(cursor);

        var mouseX = 0, mouseY = 0, curX = 0, curY = 0;

        document.addEventListener('mousemove', function (e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        var render = function () {
            curX += (mouseX - curX) * 0.18;
            curY += (mouseY - curY) * 0.18;
            cursor.style.transform = 'translate(' + curX + 'px, ' + curY + 'px) translate(-50%, -50%) scale(' +
                (cursor.classList.contains('zha-cursor-visible') ? 1 : 0.4) + ')';
            requestAnimationFrame(render);
        };
        requestAnimationFrame(render);

        var isBangla = document.documentElement.lang === 'bn';

        workBoxes.forEach(function (box) {
            var isVideo = box.classList.contains('video-view') || box.querySelector('.video-link');
            var label = isVideo ? (isBangla ? 'প্লে' : 'Play') : (isBangla ? 'দেখুন' : 'View');

            box.addEventListener('mouseenter', function () {
                cursor.textContent = label;
                cursor.classList.add('zha-cursor-visible');
            });
            box.addEventListener('mouseleave', function () {
                cursor.classList.remove('zha-cursor-visible');
            });
        });
    }
})();
