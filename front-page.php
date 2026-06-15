<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that other
 * 'pages' on your WordPress site will use a different template.
 *
* @package underscores
 */

get_header(); ?>

<div class="hm-bnr-awards-main">
<section class="banner-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_bnr_sec'); ?>
   </div>
</section>

<section class="hm-awards-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_awards_sec'); ?>
   </div>
</section>
</div>

<section class="hm-florida-securities-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_florida_securities_sec'); ?>
   </div>
</section>

<section class="hm-practice-areas-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_practice_areas_sec'); ?>
   </div>
</section>

<section class="hm-pract-areas-btm-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_pract_areas_btm_sec'); ?>
   </div>
</section>

<section class="hm-our-videos-sec">
<div class="hm-our-videos-sec-before"></div> 
<div class="container">
<?php dynamic_sidebar('our_videos_sec'); ?>
</div>
</section>

<section class="hm-our-videos-btm-awds-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_our_videos_btm_awds_sec'); ?>
   </div>
</section>

<section class="hm-investor-rights-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_investor_rights_sec'); ?>
   </div>
</section>

<section class="hm-our-team-sec">
<div class="container">
<?php dynamic_sidebar('our_team_sec'); ?>
</div>
</section>

<section class="hm-testimonials">
   <div class="container">
      <?php get_template_part( 'template-parts/testimonials', 'block' ); ?>
   </div>
</section>

<section class="hm-blog-sec">
   <div class="our-blog-blk">
      <div class="our-blog-img"><img width="1180" height="523" src="<?php echo get_stylesheet_directory_uri(); ?>/images/hm-blogtop-bnrbg-img.webp" alt="Legal News & Insights" class="wmu-preview-img" rel="noindex nofollow"></div>
   </div>
   <div class="container">
      <?php get_template_part( 'template-parts/blog', 'block' ); ?>
   </div>
</section>


<section class="hm-form-sec">
   <div class="container">
      <?php dynamic_sidebar('hm_form_sec'); ?>
      <div class="hm-form-main">
         <div class="hm-form-left-map">
            <?php dynamic_sidebar('hm_form_left_sidbar'); ?>
        </div>
        <div class="hm-form-right-frm">
            <?php dynamic_sidebar('hm_form_right_sidbar'); ?>
        </div>
      </div>
   </div>
</section>

<?php get_footer(); ?> <!-- Includes footer.php -->