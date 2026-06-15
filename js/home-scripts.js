jQuery(document).ready(function($) {
    jQuery('.hm-awards-main').owlCarousel({
        loop: true,
        touchDrag: true,
        mouseDrag: true,
        nav: true,
        dots: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        items: 1,
        margin: 20,
        autoplay: true,
        responsive: {
            0: {
                items: 1
            },
            481: {
                items: 1,
                margin: 20
            },
            769: {
                items: 4,
                margin: 30
            },
            1025: {
                items: 6,
                margin: 45
            },
            1281: {
                items: 6,
                margin: 55
            },
            1367: {
                items: 6,
                margin: 65
            },
            1441: {
                items: 6,
                margin: 75
            },
            1551: {
                items: 6,
                margin: 85
            },
            1681: {
                items: 6,
                margin: 100
            }
        }
    });
});
// jQuery(document).ready(function($) {
//     jQuery('.pract-areas-btm-main').owlCarousel({
//         loop: false,
//         touchDrag: true,
//         mouseDrag: true,
//         nav: false,
//         dots: false,
//         autoplayTimeout: 3000,
//         autoplayHoverPause: true,
//         items: 3,
//         margin: 0,
//         autoplay: true,
//         responsive: {
//             0: {
//                 items: 1
//             },
//             1025: {
//                 items: 4
//             }
//         }
//     });
// });
 

jQuery(document).ready(function($) {
    jQuery('.hm-blog-blk').owlCarousel({
        loop: true,
        touchDrag: true,
        mouseDrag: true,
        nav: true,
        dots: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        items: 1,
        margin: 30,
        autoplay: true,
        responsive: {
            0: {
                items: 1
            },
            1025: {
                items: 3
            },
        }
    });
});

jQuery(document).ready(function($) {
    jQuery('.hm-our-videos-btm-awds').owlCarousel({
        loop: false,
        touchDrag: true,
        mouseDrag: true,
        nav: false,
        dots: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        items: 1,
        margin: 0,
        autoplay: false,
        responsive: {
            0: {
                items: 1,
                margin: 20,
            },
            481: {
                items: 1,
                margin: 20,
            },
            768: {
                items: 4,
                margin: 20,
                loop: true,
            },
            1025: {
                items: 6,
            }
        }
    });
});

jQuery(document).ready(function($) {
	jQuery('.testi-blk').owlCarousel({
        loop: true,
        touchDrag: true,
        mouseDrag: true,
        nav: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        items: 2,
        margin: 0,
        autoplay: true,
        responsive: {
            0: {
                items: 1
            },
            1025: {
                items: 2
            },
        }
    });
});

 
jQuery(document).ready(function() {
    mobilesliders();
    jQuery(window).resize(mobilesliders);
    function mobilesliders() {
        if (jQuery(window).width() <= 1024) {
            jQuery('.pract-areas-btm-main').addClass('owl-carousel').owlCarousel({
                loop: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                touchDrag: true,
                items: 1,
                mouseDrag: true,
                nav: true,
                dots: false,
                margin: 20,
                autoHeight: true
            });
        } else {
            jQuery('.pract-areas-btm-main').trigger('destroy.owl.carousel').removeClass('owl-carousel');
        }
    }
});

 
jQuery(window).on('load', function () {

    var $main = $('.our-team-slider');
    var $thumb = $('.our-team-tab-list');
    var $bgTitles = $('.our-team-bg-title-list .our-team-bg-title');

    var navArrows = [
        '<button type="button" class="owl-prev"><span>&#10094;</span></button>',
        '<button type="button" class="owl-next"><span>&#10095;</span></button>'
    ];

    /* =========================
       MAIN SLIDER
    ========================= */
    $main.owlCarousel({
        items: 1,
        loop: true,
        nav: true,
        margin: 20,
        autoplay: true,
        navText: navArrows,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        smartSpeed: 600,
        mouseDrag: true,
        touchDrag: true
    });

    /* =========================
       THUMB SLIDER
    ========================= */
    $thumb.owlCarousel({
        items: 4,
        loop: true,
        nav: true,
        autoplay: true,
        navText: navArrows,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        margin: 25,
        smartSpeed: 600,
        mouseDrag: true,
        touchDrag: true,
        slideBy: 1,
        responsive: {
            0: {
                items: 1,
                margin: 15
            },
            481: {
                items: 3,
                margin: 20
            },
            768: {
                items: 4,
                margin: 20
            },
            1024: {
                items: 4,
                margin: 25
            }
        }
    });

    /* =========================
       GET REAL INDEX
    ========================= */
    function getRealIndex(event) {
        var count = event.item.count;
        var index = event.item.index;

        // Owl loop fix
        return ((index - event.relatedTarget._clones.length / 2) % count + count) % count;
    }

    /* =========================
       UPDATE ACTIVE THUMBS
    ========================= */
    function syncSliders(index) {

        var total = $thumb.find('.owl-item:not(.cloned)').length;
        var $realItems = $thumb.find('.owl-item:not(.cloned)');

        index = ((index % total) + total) % total;

        // Reset
        $thumb.find('.owl-item').removeClass('current active-thumb');
        $bgTitles.removeClass('active');

        // Current thumb
        $realItems.eq(index).addClass('current active-thumb');

        // Next thumbs
        for (var i = 1; i < 4; i++) {
            var next = (index + i) % total;
            $realItems.eq(next).addClass('active-thumb');
        }

        // BG title
        $bgTitles.eq(index).addClass('active');

        // Move thumb carousel correctly
        $thumb.trigger('to.owl.carousel', [index, 300, true]);
    }

    /* =========================
       MAIN CHANGED
    ========================= */
    $main.on('changed.owl.carousel', function (event) {
        var index = getRealIndex(event);
        syncSliders(index);
    });

    /* =========================
       THUMB CLICK
    ========================= */
    $thumb.on('click', '.owl-item', function (e) {
        e.preventDefault();

        var total = $thumb.find('.owl-item:not(.cloned)').length;
        var clickedIndex;

        if ($(this).hasClass('cloned')) {
            // Match cloned position to real item
            clickedIndex = $(this).index() % total;
        } else {
            clickedIndex = $(this).index();
        }

        clickedIndex = ((clickedIndex % total) + total) % total;

        // Main slider sync
        $main.trigger('to.owl.carousel', [clickedIndex, 600, true]);

        syncSliders(clickedIndex);
    });

    /* =========================
       INITIAL LOAD FIX
    ========================= */
    setTimeout(function () {
        $main.trigger('refresh.owl.carousel');
        $thumb.trigger('refresh.owl.carousel');

        $main.trigger('to.owl.carousel', [0, 0, true]);

        syncSliders(0);

    }, 500);

});