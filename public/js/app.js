document.addEventListener('DOMContentLoaded', function () {

    const header = document.querySelector('.site-header');

    if (!header) {
        console.error('Header not found!');
        return;
    }

    window.addEventListener('scroll', function () {

        if (window.scrollY > 30) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

    });

});

// Close mobile navigation after clicking a link
document.addEventListener('DOMContentLoaded', function () {

    const navigation = document.querySelector('#mainNavigation');

    if (!navigation) return;

    const links = navigation.querySelectorAll('.nav-link:not(.dropdown-toggle)');

    links.forEach(function (link) {
        link.addEventListener('click', function () {

            if (window.innerWidth < 992) {
                const collapse = bootstrap.Collapse.getOrCreateInstance(navigation);
                collapse.hide();
            }

        });
    });

});

// Scroll reveal animation
document.addEventListener('DOMContentLoaded', function () {

    const revealElements = document.querySelectorAll('.reveal');

    if (!revealElements.length) return;

    const observer = new IntersectionObserver(function (entries, observer) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.15
    });

    revealElements.forEach(function (element) {
        observer.observe(element);
    });

});