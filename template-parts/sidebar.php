<?php
   /**
   * The template for displaying Sidebar for pages
   *
   * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
   *
   * @package WordPress
   * @since 1.0.0
   */
   ?>

<?php dynamic_sidebar('sidebar_form'); ?>

<?php dynamic_sidebar('page_sidebar'); ?>

<section class="widget sd-testi">
    <div class="widget-title">Testimonials</div>
    <div class="sidebar-testi owl-carousel">
        <?php $testimonial = new WP_Query( array(
            'post_type' => 'review',
            'posts_per_page' => -1,
            'order_by' => 'date',
            'order' => 'DESC',
        ));
        if($testimonial->have_posts()) :
            while ($testimonial->have_posts()) :
			 $testimonial->the_post(); ?>
                <div class="testi-item">            
                    <div class="star-rat"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/sdbar-testimonial-stars-img.webp" alt="Star Rat image" width="156" height="30"></div>
                    <div class="showcontent"><?php the_content(); ?></div>
                    <div class="sd-testi-item-btn"> <span>Read more</span></div>
                    <div class="sidebar-testi-title">- <?php echo get_the_title(); ?></div>
                </div>
            <?php endwhile; wp_reset_postdata();    
        endif; ?>
    </div>
</section>

<?php dynamic_sidebar('loc_sidebar'); ?>