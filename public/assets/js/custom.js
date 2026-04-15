(function ($) {

    "use strict";

    // =========================
    // FIX NAVBAR SCROLL (INI INTI MASALAH LU)
    // =========================
    $(window).scroll(function () {
        var scroll = $(window).scrollTop();
        var header = $(".header-area");

        if (scroll > 50) {
            header.addClass("background-header");
        } else {
            header.removeClass("background-header");
        }
    });

    // =========================
    // OWL CAROUSEL
    // =========================
    $('.owl-service-item').owlCarousel({
        items: 3,
        loop: true,
        dots: true,
        nav: true,
        autoplay: true,
        margin: 30,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 3 }
        }
    });

    $('.owl-courses-item').owlCarousel({
        items: 4,
        loop: true,
        dots: true,
        nav: true,
        autoplay: true,
        margin: 30,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 4 }
        }
    });

    // =========================
    // MENU MOBILE
    // =========================
    if ($('.menu-trigger').length) {
        $(".menu-trigger").on('click', function () {
            $(this).toggleClass('active');
            $('.header-area .nav').slideToggle(200);
        });
    }

    // =========================
    // DROPDOWN MENU
    // =========================
    const dropdownOpener = $('.main-nav ul.nav .has-sub > a');

    if (dropdownOpener.length) {
        dropdownOpener.each(function () {
            var _this = $(this);

            _this.on('click', function (e) {
                var parent = _this.parent('li');
                var submenu = parent.find('> ul.sub-menu');

                if (submenu.is(':visible')) {
                    submenu.slideUp(200);
                    parent.removeClass('is-open-sub');
                } else {
                    $('.sub-menu').slideUp(200);
                    $('.has-sub').removeClass('is-open-sub');

                    submenu.slideDown(200);
                    parent.addClass('is-open-sub');
                }

                e.preventDefault();
            });
        });
    }

})(window.jQuery);