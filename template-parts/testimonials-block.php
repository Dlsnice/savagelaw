<div class="hm-testi-block">
    <div class="testi-tp-heading">
    <h2 class="text-heading">What Our Clients Are Saying</h2>
    <div class="testi-sub-text">Our Testimonials</div>
    </div>
    <div class="testi-blk owl-carousel">
        <?php $testimonial = new WP_Query( array(
            'post_type' => 'review',
            'posts_per_page' => 5,
            'order_by' => 'date',
            'order' => 'DESC',
        ));
        if($testimonial->have_posts()) :
            while ($testimonial->have_posts()) :
                $testimonial->the_post(); ?>
                <div class="hm-testi-item">
                    <div class="hm-testi-cont">
                        <div class="star-rat"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/star-img.webp" alt="star rat image" width="183" height="28"></div>
                        <p class="description"><?php echo wp_trim_words(get_the_content(), 95); ?></p>
                        <spna class="author">-<?php echo get_the_title(); ?></spna>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata();
        endif; ?>
    </div>
    <div class="testi-btn"><a href="<?php echo esc_url(home_url('/')); ?>testimonials/" class="cmn-btn">View All Testimonial</a></div>
</div>