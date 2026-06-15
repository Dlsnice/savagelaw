<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package underscores
 */

get_header();
?>


<div class="page_bnr sg_blog_banr">
    <div class="page_bnr_blk">
        <div class="container1">
            <div class="page_title">
                <div class="page_bnr_title">Our Blog</div>
                <div class="inrpg-breadcrumbs">
                    <?php if (function_exists('yoast_breadcrumb')) {
                        yoast_breadcrumb();
                    } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page_default sg_blog_page">
    <div class="container1">
        <div class="page_content">
            <div class="genpg-rite">

                <h1><?php the_title(); ?></h1>

                <div class="post-info">
                    <div class="author"><?php echo get_option('blogname') ?></div>
                    | <div class="post-dt"><?php echo get_the_date("M d, Y"); ?></div>
                </div>

                <div class="sg-blog-soc-icons">
                    <a href="https://twitter.com/intent/tweet?text=Tom%20Brady%20possibly%20sacked%3F%20%20Kevin%20O%E2%80%99Leary%20maybe%20eaten%20by%20sharks%3F%20%E2%80%93%20Potential%20Spokesperson%20Liability%20in%20the%20Aftermath%20of%20FTX%20Crypto%20Collapse%3A%20Legal%20Implications%20and%20Responsibilities&url=https%3A%2F%2Fwww.savagelaw.us%2Fblog%2Ftom-brady-possibly-sacked-kevin-oleary-maybe-eaten-by-sharks-potential-spokesperson-liability-in-the-aftermath-of-ftx-crypto-collapse-legal-implications-and-responsibilities%2F" class="x" target="_blank" rel="noopener noreferrer">twitter</a>
                                        
                    <a href="http://www.linkedin.com/shareArticle?mini=true&url=https%3A%2F%2Fwww.savagelaw.us%2Fblog%2Ftom-brady-possibly-sacked-kevin-oleary-maybe-eaten-by-sharks-potential-spokesperson-liability-in-the-aftermath-of-ftx-crypto-collapse-legal-implications-and-responsibilities%2F%3Futm_medium%3Dsocial%26utm_source%3Dlinkedin%26utm_campaign%3DSavage%20Villoch%20Law-2024-04-02-3257&title=Tom%20Brady%20possibly%20sacked%3F%20%20Kevin%20O%E2%80%99Leary%20maybe%20eaten%20by%20sharks%3F%20%E2%80%93%20Potential%20Spokesperson%20Liability%20in%20the%20Aftermath%20of%20FTX%20Crypto%20Collapse%3A%20Legal%20Implications%20and%20Responsibilities" class="linkedin" target="_blank" rel="noopener noreferrer">LinkedIn</a>

                    <a href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fwww.savagelaw.us%2Fblog%2Ftom-brady-possibly-sacked-kevin-oleary-maybe-eaten-by-sharks-potential-spokesperson-liability-in-the-aftermath-of-ftx-crypto-collapse-legal-implications-and-responsibilities%2F%3Futm_medium%3Dsocial%26utm_source%3Dfacebook%26utm_campaign%3DSavage%20Villoch%20Law-2024-04-02-3257" class="facebook" target="_blank" rel="noopener noreferrer">Facebook</a>
                    
                </div>

                <?php $img_url = (has_post_thumbnail()) ? get_the_post_thumbnail_url(get_the_ID(), 'full_blog_img') : get_stylesheet_directory_uri() . '/images/default-post-img.webp'; ?>
                <div class="single-post-thumbnail">
                    <img src="<?php echo $img_url; ?>" alt="<?php echo get_the_title(); ?>" width="830" height="360">
                </div>

                <div class="single-post-content">
                    <?php while (have_posts()):
                        the_post();
                        the_content();
                    ?>
                        <div class="singlepost-category"><p>Posted In: <?php the_category(', '); ?></p></div>
                        
                        <?php echo do_shortcode('[CommonBlock]'); ?>

                        <?php
                        $nextPost = get_next_post();
                        $prevPost = get_previous_post();
                    endwhile; ?>
                    <div class="page-navi">
                        <?php if ($prevPost) { ?>
                            <div class="page-navi-block page-navi-pre"> <a class="cmn-btn"
                                    href="<?php echo get_permalink($prevPost->ID); ?>">Previous Post</a> </div>
                        <?php } ?>
                        <?php if ($nextPost) { ?>
                            <div class="page-navi-block page-navi-nxt"> <a class="cmn-btn"
                                    href="<?php echo get_permalink($nextPost->ID); ?>">Next Post</a></div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="genpg-lft">
                <?php get_template_part('template-parts/sidebar-blog'); ?>
            </div>

        </div>
    </div>
</div>


<?php
get_footer();
