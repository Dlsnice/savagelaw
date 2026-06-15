<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package underscores
 */

?>

<?php if( !is_front_page() ) : ?>

<section class="hm-awards-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_awards_sec'); ?>
   </div>
</section>

<section class="hm-investor-rights-sec footer-top-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_investor_rights_sec'); ?>
   </div>
</section>


<?php endif; ?>


<footer class="site-footer">
    <div class="container">
        <div class="ftr-menu">
            <?php wp_nav_menu([ 'theme_location' => 'footer-menu', 'menu_class' => 'footer-menu-class',  ]); ?>
        </div>
        <div class="hm-footer-main">
        <div class="ftr-logo">
            <?php
            $image_url = get_stylesheet_directory_uri() . '/images/hm-footer-logo.webp';
            $dimensions = @getimagesize( $image_url );
            ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" <?php echo $dimensions ? ' width="' . esc_attr( $dimensions[0] ) . '" height="' . esc_attr( $dimensions[1] ) . '"' : ''; ?>>
            </a>
            <p>Call Us <?php echo do_shortcode('[phonenumber]'); ?></p>
         </div>
        <div class="ftr-blocks"><?php dynamic_sidebar('ftr_blks'); ?></div>
        </div>
    </div>


<div class="copyrights">
    <div class="container">
        <div class="cpy-inr"><p class="copy-para">&copy; Copyright <?php echo date("Y"); ?> <?php echo get_option( 'blogname' ) ?>. All Rights Reserved.</p></div>
        <div class="ftrlink"><?php wp_nav_menu( array( 'theme_location' => 'footer2menu', 'container_class' => 'copyrightmenu' )); ?></div>
        <div class="growthlab">
            <a href="https://growthlabseo.com/" target="_blank" rel="noindex nofollow">
                <img width="232" height="50" src="<?php echo get_stylesheet_directory_uri(); ?>/images/growthlab_logo.webp" alt="Growth Lab Seo" class="wmu-preview-img" rel="noindex nofollow">
            </a>
        </div>
    </div>
</div>
</div>
</footer>
<?php wp_footer(); ?>


<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.min.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/owl.carousel.min.js"></script>
<?php /*<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/owlcarousel2-a11ylayer.js"></script>*/ ?>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/common.js"></script> 
<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/home-scripts.js"></script>

<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<?php if(!is_front_page()) { ?>
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/js/inner-page-scripts.js"></script>
<?php } ?>

 
<!-- <script>

jQuery(function ($) {
 
    $('.our-videos-rit').each(function () {
 
        const $section = $(this),

              $navWrap = $section.find('.vertical-nav'),

              $titles = $section.find('.vertical-nav > div'),

              $videos = $section.find('.videos-list'),

              $up = $section.find('.arrow-up'),

              $down = $section.find('.arrow-down'),
 
              visibleTitles = 6,

              total = $titles.length;
 
        let current = 0,

            itemHeight = $titles.outerHeight(true);
 
        if (!total) return;
 
        /* =========================

           TITLE WINDOW HEIGHT

        ========================= */

        $section.find('.vertical-nav-wrap').css({

            height: itemHeight * visibleTitles,

            overflow: 'hidden'

        });
 
        /* =========================

           VIDEO SLIDER

        ========================= */

        $videos.slick({

            vertical: true,

            verticalSwiping: true,

            slidesToShow: 2,

            slidesToScroll: 1,

            arrows: false,

            infinite: true,

            speed: 500,

            adaptiveHeight: false,

            touchMove: true,
 
            responsive: [

                {

                    breakpoint: 1025, // 1024px and below

                    settings: {

                        slidesToShow: 1,

                        slidesToScroll: 1

                    }

                }

            ]

        });
 
        /* =========================

           MATCH VIDEO ITEMS TO TITLES

        ========================= */

        $videos.find('.video-item').each(function (i) {

            $(this).attr('data-title', $titles.eq(i).text().trim());

        });
 
        /* =========================

           UPDATE UI

        ========================= */

        function updateUI(index) {
 
            current = (index + total) % total;
 
            /* ACTIVE TITLE */

            $titles.removeClass('is-active');

            $titles.eq(current).addClass('is-active');
 
            /* MOVE TITLE LIST */

            let moveIndex = current;
 
            if (moveIndex > total - visibleTitles) {

                moveIndex = 0;

            }
 
            $navWrap.css({

                transform: `translateY(-${moveIndex * itemHeight}px)`,

                transition: 'transform .45s ease'

            });

        }
 
        /* =========================

           INIT

        ========================= */

        updateUI(0);
 
        /* =========================

           TITLE CLICK

        ========================= */

        $titles.on('click', function () {
 
            current = $(this).index();
 
            $videos.slick('slickGoTo', current);
 
            updateUI(current);

        });
 
        /* =========================

           NEXT BUTTON

        ========================= */

        $down.on('click', function (e) {
 
            e.preventDefault();
 
            current = (current + 1) % total;
 
            $videos.slick('slickGoTo', current);
 
            updateUI(current);

        });
 
        /* =========================

           PREV BUTTON

        ========================= */

        $up.on('click', function (e) {
 
            e.preventDefault();
 
            current = (current - 1 + total) % total;
 
            $videos.slick('slickGoTo', current);
 
            updateUI(current);

        });
 
        /* =========================

           SWIPE / SLIDE CHANGE

        ========================= */

        $videos.on('afterChange', function (e, slick, slide) {

            updateUI(slide);

        });
 
        /* =========================

           WINDOW RESIZE

        ========================= */

        $(window).on('resize', function () {
 
            itemHeight = $titles.outerHeight(true);
 
            $section.find('.vertical-nav-wrap').css({

                height: itemHeight * visibleTitles

            });
 
            updateUI(current);

        });
 
    });
 
});
</script> -->

</body>
</html>
