<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package underscores
 */

?>

<div class="post-item">
    <div class="post-img">
        <?php $img_url = (has_post_thumbnail()) ? get_the_post_thumbnail_url(get_the_ID(), 'blog_img') : get_stylesheet_directory_uri().'/images/default-img.webp'; ?>
        <div class="blog-post-img"><a href="<?php the_permalink(); ?>"><img src="<?php echo $img_url; ?>" alt="<?php echo get_the_title(); ?>" width="548" height="372"></a></div>
    </div>
    <div class="post-cnt">
        <div class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></div>
        <div class="post-btn"><a href="<?php the_permalink(); ?>" class="blg-btn">Read More</a></div>
    </div>
</div>