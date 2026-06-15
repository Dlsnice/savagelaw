<?php
/**
 * Template Name: Single Team Page
 *
 * @package underscores
 */
get_header(); ?>

<div class="page_bnr">
    <div class="page_bnr_blk <?php if (has_post_thumbnail()) { ?>bnroverlay<?php } ?>" <?php if (has_post_thumbnail()) { ?>style="background-image: url(<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>);"<?php } ?>>
        <div class="container1">
            <div class="page_title">
                <h1 class="page_bnr_title"><?php the_title(); ?></h1>
                <div class="inrpg-breadcrumbs">
                    <?php if ( function_exists('yoast_breadcrumb') ) { yoast_breadcrumb(); } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page_default sngl-team">
    <div class="container1">
        <div class="page_content">
            <div class="genpg-rite">
                <?php
                    $image        = get_field('single_profile_image');
                    $name         = get_field('single_profile_name');
                    $designation  = get_field('single_profile_designation');
                    $call_text    = get_field('single_profile_call_text');
                    $contact_text = get_field('single_profile_contact_text');
                    $contact_link = get_field('single_profile_contact_link');
                    $button_url = get_field('single_profile_button_link');
                    ?>
                    <div class="attorney-card">
                        <div class="in-attrny-blk">    
                            <div class="in-attrny-img-blk">
                                <?php if ($image) : ?>
                                    <div class="in-attrny-img"> <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" width="274" height="468"> </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="in-attrny-cnt">
                                
                                <?php if ($name) : ?>
                                    <div class="attrny-name"> <?php echo nl2br(esc_html($name)); ?></div>
                                <?php endif; ?>

                                <?php if ($designation) : ?> 
                                    <div class="catagory"> <?php echo esc_html($designation); ?> </div>
                                <?php endif; ?>

                                    <div class="call-btn-cnt">
                                        <?php if ($call_text) : ?>
                                            <div class="call-text"> <?php echo esc_html($call_text); ?> </div>
                                        <?php endif; ?>
                                        <?php echo do_shortcode('[phonenumber]'); ?>
                                    </div>

                                    <?php
                                    $button_target = !empty($contact_link['target']) ? $contact_link['target'] : '_self';
                                    ?>

                                    <div class="conct-btn">
                                        <a class="cmn-btn" href="<?php echo esc_url($button_url); ?>" target="<?php echo esc_attr($button_target); ?>">Schedule A Consultation</a>
                                    </div>
                            </div>
                        </div>
                        
                    </div>
                <?php while (have_posts()):the_post();
                    the_content();
                endwhile; ?>
            </div>

            <div class="genpg-lft">
                <?php get_template_part('template-parts/sidebar'); ?>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>