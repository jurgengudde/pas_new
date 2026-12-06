(function () {
    'use strict';
    var cards = document.querySelectorAll('.concert-card');
    cards.forEach(function (card) {
        card.addEventListener('mouseenter', function () {
            card.style.transform = 'translateY(-2px)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });
})();
