// header js
jQuery(document).ready(function($) {

    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 1) {
            $('.header__box').addClass('header__box--scrolled');
        } else {
            $('.header__box').removeClass('header__box--scrolled');
        }
    });

});