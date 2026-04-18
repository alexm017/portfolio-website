(function () {
    var toggleWrap = document.getElementById('mobile-nav-toggle');
    var sidebar = document.getElementById('sidebar');
    var button = toggleWrap ? toggleWrap.querySelector('button') : null;

    if (!button || !sidebar) {
        return;
    }

    function closeNav() {
        document.body.classList.remove('nav-open');
        button.setAttribute('aria-expanded', 'false');
    }

    function openNav() {
        document.body.classList.add('nav-open');
        button.setAttribute('aria-expanded', 'true');
    }

    button.addEventListener('click', function (event) {
        event.stopPropagation();
        if (document.body.classList.contains('nav-open')) {
            closeNav();
            return;
        }
        openNav();
    });

    document.addEventListener('click', function (event) {
        if (window.innerWidth > 740 || !document.body.classList.contains('nav-open')) {
            return;
        }

        var target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        if (!sidebar.contains(target) && !button.contains(target)) {
            closeNav();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeNav();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 740) {
            closeNav();
        }
    });

    var navLinks = sidebar.querySelectorAll('a');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 740) {
                closeNav();
            }
        });
    });
})();

(function () {
    function applyResponsiveState() {
        var root = document.documentElement;
        var viewportWidth = window.innerWidth || root.clientWidth || 0;
        root.style.setProperty('--device-vw', String(viewportWidth) + 'px');

        root.classList.toggle('phone-compact', viewportWidth <= 560);
        root.classList.toggle('phone-tight', viewportWidth <= 430);
    }

    var rafId = 0;
    function scheduleResponsiveUpdate() {
        if (rafId !== 0) {
            window.cancelAnimationFrame(rafId);
        }
        rafId = window.requestAnimationFrame(function () {
            rafId = 0;
            applyResponsiveState();
        });
    }

    window.addEventListener('resize', scheduleResponsiveUpdate, { passive: true });
    window.addEventListener('orientationchange', scheduleResponsiveUpdate, { passive: true });
    window.addEventListener('load', scheduleResponsiveUpdate);
    document.addEventListener('DOMContentLoaded', scheduleResponsiveUpdate);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(scheduleResponsiveUpdate).catch(function () {
            scheduleResponsiveUpdate();
        });
    }

    scheduleResponsiveUpdate();
})();
