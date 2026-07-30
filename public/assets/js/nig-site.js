document.addEventListener('DOMContentLoaded', function () {
    // ---- FAQ accordion ----
    document.querySelectorAll('.nig-faq-question').forEach(function (question) {
        question.addEventListener('click', function () {
            var item = question.closest('.nig-faq-item');
            var wasOpen = item.classList.contains('is-open');

            item.parentElement.querySelectorAll('.nig-faq-item').forEach(function (el) {
                el.classList.remove('is-open');
            });

            if (!wasOpen) {
                item.classList.add('is-open');
            }
        });
    });

    // ---- Product filter chips ----
    var chips = document.querySelectorAll('.nig-filter-chip');
    var cards = document.querySelectorAll('[data-product-category]');

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (c) { c.classList.remove('is-active'); });
            chip.classList.add('is-active');

            var target = chip.getAttribute('data-filter');

            cards.forEach(function (card) {
                var match = target === 'all' || card.getAttribute('data-product-category') === target;
                card.style.display = match ? '' : 'none';

                if (match && window.gsap) {
                    window.gsap.fromTo(card, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.4 });
                }
            });
        });
    });
});
