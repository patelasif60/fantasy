/* Opens and closes the menu on phones and tablets. */
(function () {
    var root = document.documentElement;
    var openers = document.querySelectorAll('.js-menu-open');

    function setMenu(open) {
        root.classList.toggle('ft-menu-open', open);
        openers.forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    openers.forEach(function (button) {
        button.addEventListener('click', function () {
            setMenu(!root.classList.contains('ft-menu-open'));
        });
    });

    document.querySelectorAll('.js-menu-close').forEach(function (button) {
        button.addEventListener('click', function () { setMenu(false); });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setMenu(false);
    });
})();

/* Opens the links of the public pages on phones and tablets. */
(function () {
    var button = document.querySelector('.js-links-toggle');
    var links = document.getElementById('ft-links');
    if (!button || !links) return;

    button.addEventListener('click', function () {
        button.setAttribute('aria-expanded', links.classList.toggle('is-open') ? 'true' : 'false');
    });
})();
