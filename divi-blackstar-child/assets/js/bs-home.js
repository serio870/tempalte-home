(function () {
    'use strict';

    var header = document.querySelector('[data-bs-home-header]');
    var toggle = document.querySelector('[data-bs-home-menu-toggle]');
    var menu = document.querySelector('[data-bs-home-menu]');

    function setHeaderState() {
        if (!header) {
            return;
        }

        header.classList.toggle('is-scrolled', window.scrollY > 12);
    }

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            document.body.classList.toggle('bs-home-menu-open', !isOpen);
        });

        menu.addEventListener('click', function (event) {
            if (event.target.tagName !== 'A') {
                return;
            }

            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('bs-home-menu-open');
        });
    }

    setHeaderState();
    window.addEventListener('scroll', setHeaderState, { passive: true });

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.16,
            rootMargin: '0px 0px -40px 0px'
        });

        document.querySelectorAll('.bs-home-reveal').forEach(function (element) {
            observer.observe(element);
        });
    } else {
        document.querySelectorAll('.bs-home-reveal').forEach(function (element) {
            element.classList.add('is-visible');
        });
    }
})();

