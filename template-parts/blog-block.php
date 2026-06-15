<div class="hm-blog-list">
  <div class="our-blog-cnt">
     <div class="our-blog-title text-heading">Legal News & Insights</div>
     <h2 class="blog-sub-text">Our Blog Posts</h2>
  </div>
  <div class="our-blog-img our-blog-img-mbl"><img width="1180" height="523" src="<?php echo get_stylesheet_directory_uri(); ?>/images/hm-blogtop-bnrbg-img.webp" alt="Legal News &amp; Insights" class="wmu-preview-img" rel="noindex nofollow"></div>
  <div class="hm-blog-blk owl-carousel">
      <?php // WP Query to fetch the latest posts
      $args = array(
    'posts_per_page' => 3, // Display 3 latest posts, adjust as needed
    'post_status'    => 'publish', // Only show published posts
      );
      $latest_posts = new WP_Query( $args );
      if ( $latest_posts->have_posts() ) :
    while ( $latest_posts->have_posts() ) :
        $latest_posts->the_post(); ?>
        <div class="hmblg-item">
            <div class="hmblg-item-img">
                <?php $rimgurl = (has_post_thumbnail()) ? get_the_post_thumbnail_url(get_the_ID(), 'full') :  get_stylesheet_directory_uri().'/images/default-img.webp'; ?>
                <div class="hmblg-post-img">
                    <a href="<?php the_permalink(); ?>">
                        <img src="<?php echo $rimgurl; ?>" alt="<?php echo get_the_title(); ?>" />
                    </a>
                </div>
            </div>
            <div class="hmblgcnt">
                <div class="hmblg-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words( get_the_title(), 12,' [...] ', '' ); ?></a></div>
                <div class="dt-rm">
                    <div class="hmpost_btn"><a href=" <?php the_permalink(); ?>" class="cmn-btn">Read More</a></div>
                </div>
            </div>
        </div>
    <?php endwhile; wp_reset_postdata(); // Reset post data after the custom query
      else :
    echo '<p>No posts found.</p>';
      endif; ?>
  </div>
</div>