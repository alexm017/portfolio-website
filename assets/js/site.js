(function () {
    var toggleWrap = document.getElementById('mobile-nav-toggle');
    var sidebar = document.getElementById('sidebar');
    var button = toggleWrap ? toggleWrap.querySelector('button') : null;

    if (!button || !sidebar) {
        return;
    }

    function closeNav() {
        document.body.classList.remove('nav-open');
    }

    button.addEventListener('click', function (event) {
        event.stopPropagation();
        document.body.classList.toggle('nav-open');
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
