<?php
function my_child_theme_enqueue_styles()
{
    $parent_style = 'parent-style';

    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_styles');

function remove_cssjs_ver($src)
{
    if (strpos($src, '?ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'remove_cssjs_ver', 10, 2);
add_filter('script_loader_src', 'remove_cssjs_ver', 10, 2);

add_filter('widget_text', 'shortcode_unautop');
add_filter('widget_text', 'do_shortcode');
add_action('after_setup_theme', 'register_theme_menus');
/* Header logo preload class */
function custom_logo_class($html)
{
    $html = str_replace('class="custom-logo"', 'class="wmu-preview-img"', $html);
    return $html;
}
add_filter('get_custom_logo', 'custom_logo_class');

add_action('after_setup_theme', 'register_theme_menus');
function register_theme_menus()
{
    register_nav_menus([
        'main-menu' => __('Header Menu'),  // Main menu location
        'footer-menu' => __('Footer Menu'), // Footer menu location
        'footer2menu' => __('Footer2 Menu'), // Footer menu location
        'notfound' => __('PageNot Found Menu'),
    ]);
}
function add_file_types_to_uploads($file_types)
{
    $new_filetypes = array();
    $new_filetypes['svg'] = 'image/svg+xml';
    return array_merge($file_types, $new_filetypes);
}
add_filter('upload_mimes', 'add_file_types_to_uploads');

add_action('widgets_init', 'register_theme_sidebars');
function register_theme_sidebars()
{
    register_sidebar([
        'name' => __('Home Top Right'),
        'id' => 'hm_top_rit',
        'description' => __('Home Top Right'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Banner Section'),
        'id' => 'hm_bnr_sec',
        'description' => __('Banner Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Awards Section'),
        'id' => 'hm_awards_sec',
        'description' => __('Awards Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Florida Securities Section'),
        'id' => 'hm_florida_securities_sec',
        'description' => __('Home Florida Securities Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Practice Areas Section'),
        'id' => 'hm_practice_areas_sec',
        'description' => __('Home Practice Areas Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Practice Areas Bottom Section'),
        'id' => 'hm_pract_areas_btm_sec',
        'description' => __('Home Practice Areas Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Home Our Videos Section'),
        'id' => 'our_videos_sec',
        'description' => __('Our Videos Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Our Videos Bottom Section'),
        'id' => 'hm_our_videos_btm_awds_sec',
        'description' => __('Home Our Videos Bottom Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Investor Rights Section'),
        'id' => 'hm_investor_rights_sec',
        'description' => __('Home Investor Rights Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Our Team Section'),
        'id' => 'our_team_sec',
        'description' => __('Our Team Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Home Form Section'),
        'id' => 'hm_form_sec',
        'description' => __('Form Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Home Form Left Map Section'),
        'id' => 'hm_form_left_sidbar',
        'description' => __('Home Form Left Map Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Home Form Right Section'),
        'id' => 'hm_form_right_sidbar',
        'description' => __('Home Form Right Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Home Footer Blocks Section'),
        'id' => 'ftr_blks',
        'description' => __('Home Footer Blocks Section'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Page Sidebar'),
        'id' => 'page_sidebar',
        'description' => __('Page Sidebar'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Sidebar Form'),
        'id' => 'sidebar_form',
        'description' => __('Sidebar Form'),
        'before_widget' => '<div id="%1$s" class="widget %2$s sb-form">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);

    register_sidebar([
        'name' => __('Common Block'),
        'id' => 'innerpage_cmn_blk',
        'description' => __('Common Block'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Blog Archives Sidebar'),
        'id' => 'blog_archives_sidebar',
        'description' => __('Blog Archives Sidebar'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Blog Sidebar'),
        'id' => 'blog_sidebar',
        'description' => __('Blog Sidebar'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
    register_sidebar([
        'name' => __('Location Sidebar'),
        'id' => 'loc_sidebar',
        'description' => __('Location Sidebar'),
        'before_widget' => '<div id="%1$s" class="widget %2$s in-loc-sidebar">',
        'after_widget' => '</div>',
        'before_title' => '<div class="widget-title">',
        'after_title' => '</div>',
    ]);
}

require_once(get_stylesheet_directory() . '/inc/reviews-cpt.php');
require_once(get_stylesheet_directory() . '/inc/theme-options.php');



// Common Block Function

add_shortcode('CommonBlock', function () {
    ob_start(); ?>
    <div class="innerpage-common-block"><?php dynamic_sidebar('innerpage_cmn_blk'); ?></div>
    <?php return ob_get_clean();
});


if (!function_exists('my_custom_pagination')) {
    function my_custom_pagination($args = array())
    {
        global $wp_query;

        // Default settings
        $defaults = array(
            'mid_size' => 2,
            'end_size' => 1,
            'prev_text' => '&laquo; Prev',
            'next_text' => 'Next &raquo;',
            'type' => 'list',
        );

        $args = wp_parse_args($args, $defaults);

        $links = paginate_links(array(
            'total' => $wp_query->max_num_pages,
            'current' => max(1, get_query_var('paged')),
            'mid_size' => $args['mid_size'],
            'end_size' => $args['end_size'],
            'prev_text' => $args['prev_text'],
            'next_text' => $args['next_text'],
            'type' => $args['type'],
        ));

        if ($links) {
            echo '<div class="underscores-pagination clr">' . $links . '</div>';
        }
    }
}


add_filter('gform_validation', function ($validation_result) {
    $form = $validation_result['form'];
    foreach ($form['fields'] as &$field) {
        if ($field->label === 'Leave this field blank') {
            $field_value = rgpost("input_{$field->id}");
            if (!empty($field_value)) {
                $validation_result['is_valid'] = false;
            }
        }
    }
    $validation_result['form'] = $form;
    return $validation_result;
});

/*
 * Gravity form email validation text change
 */
add_filter('gform_field_validation', function ($result, $value, $form, $field) {

    if ($field->type == 'email' && !$result['is_valid']) {
        $result['message'] = 'Please enter a valid email address.';
    }

    return $result;

}, 10, 4);