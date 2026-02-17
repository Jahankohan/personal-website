<?php
/**
 * Personal Website Design Theme Functions
 *
 * @package Personal_Website_Design
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup function
 */
function personal_website_design_setup() {
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    
    // Add theme support for custom header
    add_theme_support('custom-header');
    
    // Add theme support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add custom oEmbed providers if needed
    wp_oembed_add_provider('https://www.linkedin.com/posts/*', 'https://www.linkedin.com/oembed', false);
    wp_oembed_add_provider('https://www.linkedin.com/pulse/*', 'https://www.linkedin.com/oembed', false);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary'   => esc_html__('Primary Menu', 'personal-website-design'),
        'footer'    => esc_html__('Footer Menu', 'personal-website-design'),
        'social'    => esc_html__('Social Media Menu', 'personal-website-design'),
    ));
}
add_action('after_setup_theme', 'personal_website_design_setup');

/**
 * Add structured data for AEO and GEO
 */
function add_structured_data() {
    if (is_front_page()) {
        // Organization schema for homepage (GEO aspect with location)
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'url' => home_url(),
            'logo' => get_template_directory_uri() . '/assets/images/logo.png', // Update with actual logo path
            'sameAs' => array(
                // Add social media URLs
            ),
            // For GEO: Add location if applicable
            'address' => array(
                '@type' => 'PostalAddress',
                'addressCountry' => 'US', // Update with your country
                'addressRegion' => 'CA', // Update with your state/region
                'addressLocality' => 'San Francisco', // Update with your city
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>';
    } elseif (is_single() && get_post_type() == 'post') {
        // Article schema for blog posts (AEO aspect)
        global $post;
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title($post),
            'description' => get_the_excerpt($post),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author),
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'logo' => array(
                    '@type' => 'ImageObject',
                    'url' => get_template_directory_uri() . '/assets/images/logo.png', // Update
                ),
            ),
            'datePublished' => get_the_date('c', $post),
            'dateModified' => get_the_modified_date('c', $post),
            'mainEntityOfPage' => get_permalink($post),
            'image' => get_the_post_thumbnail_url($post, 'full'),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'add_structured_data');

/**
 * Register Custom Post Type for Resources (Lead Magnets)
 */
function register_resource_post_type() {
    $labels = array(
        'name'                  => _x('Resources', 'Post type general name', 'personal-website-design'),
        'singular_name'         => _x('Resource', 'Post type singular name', 'personal-website-design'),
        'menu_name'             => _x('Lead Magnets', 'Admin Menu text', 'personal-website-design'),
        'name_admin_bar'        => _x('Resource', 'Add New on Toolbar', 'personal-website-design'),
        'add_new'               => __('Add New Resource', 'personal-website-design'),
        'add_new_item'          => __('Add New Resource', 'personal-website-design'),
        'new_item'              => __('New Resource', 'personal-website-design'),
        'edit_item'             => __('Edit Resource', 'personal-website-design'),
        'view_item'             => __('View Resource', 'personal-website-design'),
        'all_items'             => __('All Resources', 'personal-website-design'),
        'search_items'          => __('Search Resources', 'personal-website-design'),
        'parent_item_colon'     => __('Parent Resources:', 'personal-website-design'),
        'not_found'             => __('No resources found.', 'personal-website-design'),
        'not_found_in_trash'    => __('No resources found in Trash.', 'personal-website-design'),
        'featured_image'        => _x('Resource Featured Image', 'Overrides the "Featured Image" phrase', 'personal-website-design'),
        'set_featured_image'    => _x('Set featured image', 'Overrides the "Set featured image" phrase', 'personal-website-design'),
        'remove_featured_image' => _x('Remove featured image', 'Overrides the "Remove featured image" phrase', 'personal-website-design'),
        'use_featured_image'    => _x('Use as featured image', 'Overrides the "Use as featured image" phrase', 'personal-website-design'),
        'archives'              => _x('Resource archives', 'The post type archive label', 'personal-website-design'),
        'insert_into_item'      => _x('Insert into resource', 'Overrides the "Insert into post" phrase', 'personal-website-design'),
        'uploaded_to_this_item' => _x('Uploaded to this resource', 'Overrides the "Uploaded to this post" phrase', 'personal-website-design'),
        'filter_items_list'     => _x('Filter resources list', 'Screen reader text for the filter links', 'personal-website-design'),
        'items_list_navigation' => _x('Resources list navigation', 'Screen reader text for the pagination', 'personal-website-design'),
        'items_list'            => _x('Resources list', 'Screen reader text for the items list', 'personal-website-design'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array(
            'slug' => 'resource',
            'with_front' => false,
        ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-download',
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
        'show_in_rest'       => true,
        'rest_base'          => 'resources',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type('resource', $args);
}
add_action('init', 'register_resource_post_type');

/**
 * Register Resource Categories Taxonomy
 */
function register_resource_taxonomy() {
    $labels = array(
        'name'                       => _x('Resource Categories', 'Taxonomy General Name', 'personal-website-design'),
        'singular_name'              => _x('Resource Category', 'Taxonomy Singular Name', 'personal-website-design'),
        'menu_name'                  => __('Resource Categories', 'personal-website-design'),
        'all_items'                  => __('All Categories', 'personal-website-design'),
        'parent_item'                => __('Parent Category', 'personal-website-design'),
        'parent_item_colon'          => __('Parent Category:', 'personal-website-design'),
        'new_item_name'              => __('New Category Name', 'personal-website-design'),
        'add_new_item'               => __('Add New Category', 'personal-website-design'),
        'edit_item'                  => __('Edit Category', 'personal-website-design'),
        'update_item'                => __('Update Category', 'personal-website-design'),
        'view_item'                  => __('View Category', 'personal-website-design'),
        'separate_items_with_commas' => __('Separate categories with commas', 'personal-website-design'),
        'add_or_remove_items'        => __('Add or remove categories', 'personal-website-design'),
        'choose_from_most_used'      => __('Choose from the most used', 'personal-website-design'),
        'popular_items'              => __('Popular Categories', 'personal-website-design'),
        'search_items'               => __('Search Categories', 'personal-website-design'),
        'not_found'                  => __('Not Found', 'personal-website-design'),
        'no_terms'                   => __('No categories', 'personal-website-design'),
        'items_list'                 => __('Categories list', 'personal-website-design'),
        'items_list_navigation'      => __('Categories list navigation', 'personal-website-design'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'rewrite'                    => array('slug' => 'resource-category'),
    );

    register_taxonomy('resource_category', array('resource'), $args);
}
add_action('init', 'register_resource_taxonomy');

/**
 * Flush rewrite rules when theme is activated
 */
function personal_website_design_flush_rewrites() {
    register_resource_post_type();
    register_resource_taxonomy();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'personal_website_design_flush_rewrites');

/**
 * Force single-resource.php template for resource post type
 */
function force_single_resource_template($template) {
    if (is_singular('resource')) {
        $new_template = locate_template(array('single-resource.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('single_template', 'force_single_resource_template');

/**
 * Add admin notice to flush rewrite rules
 */
function resource_admin_notice() {
    if (isset($_GET['flush_rewrites'])) {
        flush_rewrite_rules();
        echo '<div class="notice notice-success is-dismissible"><p>Rewrite rules flushed successfully!</p></div>';
    }
    
    // Check if we need to flush rewrites
    if (!get_option('resource_rewrites_flushed')) {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p>Custom post type updated. <a href="' . admin_url('edit.php?post_type=resource&flush_rewrites=1') . '">Click here to update permalinks</a></p>';
        echo '</div>';
    }
}
add_action('admin_notices', 'resource_admin_notice');

/**
 * Mark rewrites as flushed
 */
function mark_rewrites_flushed() {
    if (isset($_GET['flush_rewrites'])) {
        update_option('resource_rewrites_flushed', true);
    }
}
add_action('admin_init', 'mark_rewrites_flushed');

/**
 * Add default resource categories
 */
function add_default_resource_categories() {
    $categories = array(
        'whitepaper' => array(
            'name' => 'Whitepapers',
            'description' => 'In-depth technical and strategic whitepapers'
        ),
        'survey' => array(
            'name' => 'Industry Surveys',
            'description' => 'Market research and industry survey results'
        ),
        'market-insights' => array(
            'name' => 'Market Intelligence',
            'description' => 'Market analysis and business intelligence reports'
        ),
        'future-trends' => array(
            'name' => 'Future Insights',
            'description' => 'Trend analysis and future predictions'
        ),
        'case-study' => array(
            'name' => 'Case Studies',
            'description' => 'Real-world implementation case studies'
        ),
        'guide' => array(
            'name' => 'Implementation Guides',
            'description' => 'Step-by-step implementation guides'
        )
    );

    foreach ($categories as $slug => $category) {
        if (!term_exists($category['name'], 'resource_category')) {
            wp_insert_term(
                $category['name'],
                'resource_category',
                array(
                    'description' => $category['description'],
                    'slug' => $slug
                )
            );
        }
    }
}
add_action('init', 'add_default_resource_categories');

/**
 * Customize Resource admin columns
 */
function custom_resource_columns($columns) {
    $columns = array(
        'cb' => $columns['cb'],
        'title' => __('Resource Title', 'personal-website-design'),
        'resource_category' => __('Category', 'personal-website-design'),
        'resource_type' => __('Type', 'personal-website-design'),
        'resource_pages' => __('Pages', 'personal-website-design'),
        'resource_size' => __('File Size', 'personal-website-design'),
        'downloads' => __('Downloads', 'personal-website-design'),
        'date' => __('Date', 'personal-website-design')
    );
    return $columns;
}
add_filter('manage_resource_posts_columns', 'custom_resource_columns');

/**
 * Populate custom resource columns
 */
function custom_resource_column_content($column, $post_id) {
    switch ($column) {
        case 'resource_category':
            $terms = get_the_terms($post_id, 'resource_category');
            if ($terms && !is_wp_error($terms)) {
                $term_names = array();
                foreach ($terms as $term) {
                    $term_names[] = $term->name;
                }
                echo implode(', ', $term_names);
            } else {
                echo '—';
            }
            break;
            
        case 'resource_type':
            $type = get_post_meta($post_id, 'resource_category', true);
            echo $type ? ucfirst(str_replace('-', ' ', $type)) : '—';
            break;
            
        case 'resource_pages':
            $pages = get_post_meta($post_id, 'resource_pages', true);
            echo $pages ? $pages . ' pages' : '—';
            break;
            
        case 'resource_size':
            $size = get_post_meta($post_id, 'resource_size', true);
            echo $size ? $size : '—';
            break;
            
        case 'downloads':
            $downloads = get_post_meta($post_id, 'resource_downloads', true);
            echo $downloads ? number_format($downloads) : '0';
            break;
    }
}
add_action('manage_resource_posts_custom_column', 'custom_resource_column_content', 10, 2);

/**
 * Add Resource admin menu styling
 */
function resource_admin_menu_styling() {
    echo '<style>
        #menu-posts-resource .wp-menu-image:before {
            color: #00D4FF !important;
        }
        #menu-posts-resource:hover .wp-menu-image:before,
        #menu-posts-resource.wp-has-current-submenu .wp-menu-image:before {
            color: #fff !important;
        }
        .post-type-resource .page-title-action {
            background: linear-gradient(135deg, #00D4FF, #8A2BE2) !important;
            border: none !important;
            color: white !important;
        }
        .post-type-resource .page-title-action:hover {
            opacity: 0.9 !important;
        }
    </style>';
}
add_action('admin_head', 'resource_admin_menu_styling');

/**
 * Enqueue scripts and styles
 */
function personal_website_design_enqueue_assets() {
    // Enqueue Tailwind CSS
    wp_enqueue_style(
        'personal-website-design-tailwind',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0.0'
    );
    
    // Enqueue main JavaScript
    wp_enqueue_script(
        'personal-website-design-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
    
    // Enqueue particles.js
    wp_enqueue_script(
        'particles-js',
        'https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js',
        array(),
        '2.0.0',
        true
    );
    
    // Enqueue animated charts CSS and JS
    wp_enqueue_style(
        'animated-charts-css',
        get_template_directory_uri() . '/assets/css/animated-charts.css',
        array(),
        '1.0.0'
    );
    
    wp_enqueue_script(
        'animated-charts-js',
        get_template_directory_uri() . '/assets/js/animated-charts.js',
        array(),
        '1.0.0',
        true
    );
    
    // Localize script for AJAX
    wp_localize_script('personal-website-design-main', 'personal_website_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('personal_website_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'personal_website_design_enqueue_assets');

/**
 * Customize comment form
 */
function personal_website_design_comment_form_defaults($defaults) {
    $defaults['comment_notes_after'] = '';
    return $defaults;
}
add_filter('comment_form_defaults', 'personal_website_design_comment_form_defaults');

/**
 * Register widget areas
 */
function personal_website_design_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'personal-website-design'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'personal-website-design'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Area', 'personal-website-design'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here for the footer.', 'personal-website-design'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'personal_website_design_widgets_init');

/**
 * Custom excerpt length
 */
function personal_website_design_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'personal_website_design_excerpt_length');

/**
 * Custom excerpt more link
 */
function personal_website_design_excerpt_more($more) {
    return ' <a href="' . get_permalink() . '" class="read-more">Read More</a>';
}
add_filter('excerpt_more', 'personal_website_design_excerpt_more');

/**
 * Add custom image sizes
 */
function personal_website_design_image_sizes() {
    add_image_size('hero-image', 1200, 600, true);
    add_image_size('blog-thumbnail', 400, 250, true);
    add_image_size('resource-thumbnail', 300, 200, true);
}
add_action('after_setup_theme', 'personal_website_design_image_sizes');

/**
 * Customize login page styles
 */
function personal_website_design_login_styles() {
    wp_enqueue_style('personal-website-design-login', get_template_directory_uri() . '/assets/css/style.css');
}
add_action('login_enqueue_scripts', 'personal_website_design_login_styles');

/**
 * Remove WordPress version from head for security
 */
remove_action('wp_head', 'wp_generator');

/**
 * Security: Hide login errors
 */
function personal_website_design_hide_login_errors() {
    return 'Something is wrong!';
}
add_filter('login_errors', 'personal_website_design_hide_login_errors');

/**
 * Custom Navigation Walker for Desktop Menu
 */
class Personal_Website_Design_Nav_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<a href="' . esc_url($item->url) . '" ';
        $output .= 'class="nav-link transition-colors duration-300 hover:opacity-80" ';
        $output .= 'style="color: white;">';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }
}

/**
 * Custom Navigation Walker for Mobile Menu
 */
class Personal_Website_Design_Mobile_Nav_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<a href="' . esc_url($item->url) . '" ';
        $output .= 'class="block w-full text-left py-2 px-4 rounded-lg transition-colors" ';
        $output .= 'style="color: var(--deep-tech-blue);">';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }
}

/**
 * Fallback menu for desktop navigation
 */
function personal_website_design_fallback_menu() {
    // Get blog URL - either a dedicated blog page or the home page if it shows posts
    $blog_url = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/');
    if (get_option('show_on_front') === 'page' && !get_option('page_for_posts')) {
        // If front page is set to a static page but no blog page is set, link to index
        $blog_url = home_url('/?post_type=post');
    }
    
    $menu_items = array(
        array('title' => 'Home', 'url' => home_url('/')),
        array('title' => 'About', 'url' => home_url('/about/')),
        array('title' => 'Resources', 'url' => home_url('/resources/')),
        array('title' => 'Blog', 'url' => $blog_url),
        array('title' => 'Book', 'url' => home_url('/book/')),
    );
    
    foreach ($menu_items as $item) {
        echo '<a href="' . esc_url($item['url']) . '" class="nav-link transition-colors duration-300 hover:opacity-80" style="color: white;">' . esc_html($item['title']) . '</a>';
    }
}

/**
 * Fallback menu for mobile navigation
 */
function personal_website_design_mobile_fallback_menu() {
    // Get blog URL - either a dedicated blog page or the home page if it shows posts
    $blog_url = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/');
    if (get_option('show_on_front') === 'page' && !get_option('page_for_posts')) {
        // If front page is set to a static page but no blog page is set, link to index
        $blog_url = home_url('/?post_type=post');
    }
    
    $menu_items = array(
        array('title' => 'Home', 'url' => home_url('/')),
        array('title' => 'About', 'url' => home_url('/about/')),
        array('title' => 'Resources', 'url' => home_url('/resources/')),
        array('title' => 'Blog', 'url' => $blog_url),
        array('title' => 'Book', 'url' => home_url('/book/')),
    );
    
    foreach ($menu_items as $item) {
        echo '<a href="' . esc_url($item['url']) . '" class="block w-full text-left py-2 px-4 rounded-lg transition-colors" style="color: var(--deep-tech-blue);">' . esc_html($item['title']) . '</a>';
    }
}

/**
 * Custom Navigation Walker for Footer Menu
 */
class Personal_Website_Design_Footer_Nav_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<li>';
        $output .= '<a href="' . esc_url($item->url) . '" ';
        $output .= 'class="text-white/80 hover:text-white transition-colors">';
        $output .= esc_html($item->title);
        $output .= '</a>';
        $output .= '</li>';
    }
}

/**
 * Custom Navigation Walker for Social Menu
 */
class Personal_Website_Design_Social_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $social_icon = personal_website_design_get_social_icon_from_url($item->url);
        
        $output .= '<a href="' . esc_url($item->url) . '" ';
        $output .= 'target="_blank" rel="noopener noreferrer" ';
        $output .= 'class="w-10 h-10 rounded-full flex items-center justify-center transition-colors" ';
        $output .= 'style="background-color: rgba(255, 255, 255, 0.1);" ';
        $output .= 'onmouseover="this.style.backgroundColor=\'var(--sunset-orange)\'" ';
        $output .= 'onmouseout="this.style.backgroundColor=\'rgba(255, 255, 255, 0.1)\'" ';
        $output .= 'aria-label="' . esc_attr($item->title) . '">';
        $output .= $social_icon;
        $output .= '</a>';
    }
}

/**
 * Fallback menu for footer navigation
 */
function personal_website_design_footer_fallback_menu() {
    // Get blog URL - either a dedicated blog page or the home page if it shows posts
    $blog_url = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/');
    if (get_option('show_on_front') === 'page' && !get_option('page_for_posts')) {
        // If front page is set to a static page but no blog page is set, link to index
        $blog_url = home_url('/?post_type=post');
    }
    
    $menu_items = array(
        array('title' => 'About', 'url' => home_url('/about/')),
        array('title' => 'Resources', 'url' => home_url('/resources/')),
        array('title' => 'Blog', 'url' => $blog_url),
        array('title' => 'Book', 'url' => home_url('/book/')),
        array('title' => 'Get in Touch', 'url' => home_url('/#contact')),
        array('title' => 'Link Hub', 'url' => home_url('/links/')),
    );
    
    foreach ($menu_items as $item) {
        echo '<li>';
        echo '<a href="' . esc_url($item['url']) . '" class="text-white/80 hover:text-white transition-colors">' . esc_html($item['title']) . '</a>';
        echo '</li>';
    }
}

/**
 * Get social media icon based on icon name
 */
function personal_website_design_get_social_icon($icon_name) {
    $icons = array(
        'twitter' => '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>',
        'linkedin' => '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'github' => '<svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>',
        'mail' => '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>',
    );
    
    return isset($icons[$icon_name]) ? $icons[$icon_name] : $icons['mail'];
}

/**
 * Get social media icon based on URL
 */
function personal_website_design_get_social_icon_from_url($url) {
    if (strpos($url, 'twitter.com') !== false || strpos($url, 'x.com') !== false) {
        return personal_website_design_get_social_icon('twitter');
    } elseif (strpos($url, 'linkedin.com') !== false) {
        return personal_website_design_get_social_icon('linkedin');
    } elseif (strpos($url, 'github.com') !== false) {
        return personal_website_design_get_social_icon('github');
    } elseif (strpos($url, 'mailto:') !== false) {
        return personal_website_design_get_social_icon('mail');
    }
    
    return personal_website_design_get_social_icon('mail');
}

/**
 * Calculate reading time for posts
 */
function personal_website_design_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed
    
    return $reading_time . ' min read';
}

/**
 * Customize the theme via WordPress Customizer
 */
function personal_website_design_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('hero_section', array(
        'title'    => __('Hero Section', 'personal-website-design'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Navigating the Future of AI & Emerging Tech',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label'   => __('Hero Title', 'personal-website-design'),
        'section' => 'hero_section',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Expert insights on blockchain, artificial intelligence, and the technologies shaping tomorrow — with a human touch.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'personal-website-design'),
        'section' => 'hero_section',
        'type'    => 'textarea',
    ));
    
    // About Section
    $wp_customize->add_section('about_section', array(
        'title'    => __('About Section', 'personal-website-design'),
        'priority' => 31,
    ));
    
    $wp_customize->add_setting('about_content', array(
        'default'           => '<p>For over a decade, I\'ve been exploring the intersection of technology and human experience. What started as fascination with code evolved into a mission: making emerging technologies accessible, ethical, and beneficial for everyone.</p><p>From consulting Fortune 500 companies on AI strategy to helping startups navigate blockchain implementation, I\'ve seen firsthand how technology can either amplify or diminish our humanity. My work is guided by a simple principle: innovation without empathy is just noise.</p><p>When I\'m not decoding the latest tech trends, you\'ll find me sharing insights through writing, speaking at conferences, or spending quality time with my family — because the best technology is the kind that brings us closer together.</p>',
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control('about_content', array(
        'label'   => __('About Content', 'personal-website-design'),
        'section' => 'about_section',
        'type'    => 'textarea',
    ));
    
    // Book Section
    $wp_customize->add_section('book_section', array(
        'title'    => __('Book Section', 'personal-website-design'),
        'priority' => 32,
    ));
    
    $wp_customize->add_setting('book_title', array(
        'default'           => 'The Human Algorithm: Finding Meaning in the Age of AI',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('book_title', array(
        'label'   => __('Book Title', 'personal-website-design'),
        'section' => 'book_section',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('book_description', array(
        'default'           => 'A practical guide to maintaining your humanity while embracing the transformative power of artificial intelligence and emerging technologies. This book explores how we can shape technology that amplifies our best qualities rather than replacing them.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('book_description', array(
        'label'   => __('Book Description', 'personal-website-design'),
        'section' => 'book_section',
        'type'    => 'textarea',
    ));
    
    // Contact Section
    $wp_customize->add_section('contact_section', array(
        'title'    => __('Contact Section', 'personal-website-design'),
        'priority' => 33,
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default'           => 'hello@example.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'   => __('Contact Email', 'personal-website-design'),
        'section' => 'contact_section',
        'type'    => 'email',
    ));
}
add_action('customize_register', 'personal_website_design_customize_register');

/**
 * AJAX handler for post likes
 */
function personal_website_design_handle_like_post() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_die('Security check failed');
    }
    
    $post_id = intval($_POST['post_id']);
    
    if (!$post_id) {
        wp_send_json_error('Invalid post ID');
        return;
    }
    
    // Get current likes
    $likes = (int) get_post_meta($post_id, '_post_likes', true);
    
    // Check if user already liked (using IP or session)
    $user_likes = get_option('personal_website_user_likes', array());
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $like_key = $post_id . '_' . $user_ip;
    
    $liked = false;
    if (isset($user_likes[$like_key])) {
        // Unlike
        unset($user_likes[$like_key]);
        $likes = max(0, $likes - 1);
    } else {
        // Like
        $user_likes[$like_key] = time();
        $likes++;
        $liked = true;
    }
    
    // Update likes count
    update_post_meta($post_id, '_post_likes', $likes);
    update_option('personal_website_user_likes', $user_likes);
    
    wp_send_json_success(array(
        'likes' => $likes,
        'liked' => $liked
    ));
}
add_action('wp_ajax_like_post', 'personal_website_design_handle_like_post');
add_action('wp_ajax_nopriv_like_post', 'personal_website_design_handle_like_post');

/**
 * AJAX handler for contact form submission
 */
function personal_website_design_handle_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_die('Security check failed');
    }

    // Verify reCAPTCHA
    $recaptcha_secret = get_theme_mod('recaptcha_secret_key', '');
    if (!empty($recaptcha_secret)) {
        $recaptcha_response = $_POST['recaptcha_response'] ?? '';
        
        if (empty($recaptcha_response)) {
            wp_send_json_error('Please complete the reCAPTCHA verification');
            return;
        }
        
        $verify_response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
            'body' => array(
                'secret' => $recaptcha_secret,
                'response' => $recaptcha_response,
                'remoteip' => $_SERVER['REMOTE_ADDR']
            ),
            'timeout' => 30,
        ));

        if (is_wp_error($verify_response)) {
            error_log('reCAPTCHA API Error: ' . $verify_response->get_error_message());
            wp_send_json_error('reCAPTCHA verification service temporarily unavailable. Please try again.');
            return;
        }

        $response_body = wp_remote_retrieve_body($verify_response);
        $result = json_decode($response_body, true);

        if (!$result['success']) {
            $error_codes = isset($result['error-codes']) ? implode(', ', $result['error-codes']) : 'Unknown error';
            error_log('Contact form reCAPTCHA verification failed. Error codes: ' . $error_codes . '. Response: ' . $response_body);
            wp_send_json_error('reCAPTCHA verification failed. Error: ' . $error_codes);
            return;
        }
    }
    
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);
    $company = sanitize_text_field($_POST['company']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error('Please fill in all required fields');
        return;
    }
    
    if (!is_email($email)) {
        wp_send_json_error('Please provide a valid email address');
        return;
    }
    
    // Send email
    $to = get_theme_mod('contact_email', get_option('admin_email'));
    $email_subject = 'Contact Form: ' . $subject;
    $email_message = "Name: $name\n";
    $email_message .= "Email: $email\n";
    if ($company) {
        $email_message .= "Company: $company\n";
    }
    $email_message .= "Subject: $subject\n\n";
    $email_message .= "Message:\n$message";
    
    $headers = array(
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Reply-To: ' . $name . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8'
    );
    
    $sent = wp_mail($to, $email_subject, $email_message, $headers);
    
    // Store message in database
    $message_content = "Name: $name\n";
    $message_content .= "Email: $email\n";
    if ($company) {
        $message_content .= "Company: $company\n";
    }
    $message_content .= "Subject: $subject\n\n";
    $message_content .= "Message:\n$message";
    
    $message_id = wp_insert_post(array(
        'post_type' => 'contact_message',
        'post_title' => 'Contact from ' . $name . ' - ' . $subject,
        'post_content' => $message_content,
        'post_status' => 'publish',
        'meta_input' => array(
            'contact_name' => $name,
            'contact_email' => $email,
            'contact_company' => $company,
            'contact_subject' => $subject,
            'contact_message' => $message,
            'contact_ip' => $_SERVER['REMOTE_ADDR'],
            'contact_date' => current_time('mysql'),
            'email_sent' => $sent ? 'yes' : 'no'
        )
    ));
    
    if ($sent) {
        wp_send_json_success('Message sent successfully');
    } else {
        wp_send_json_error('Message stored but email failed to send. Please try again.');
    }
}
add_action('wp_ajax_submit_contact_form', 'personal_website_design_handle_contact_form');
add_action('wp_ajax_nopriv_submit_contact_form', 'personal_website_design_handle_contact_form');

/**
 * AJAX handler for consultancy request
 */
function personal_website_design_handle_consultancy_request() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_send_json_error('Security check failed');
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $company = sanitize_text_field($_POST['company']);
    $session_type = sanitize_text_field($_POST['session_type']);
    $message = sanitize_textarea_field($_POST['message']);

    // Basic validation
    if (empty($name) || empty($email) || empty($session_type) || empty($message)) {
        wp_send_json_error('Please fill in all required fields');
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error('Please provide a valid email address');
        return;
    }

    // Store request in database
    $request_content = "Name: $name\n";
    $request_content .= "Email: $email\n";
    if ($company) {
        $request_content .= "Company: $company\n";
    }
    $request_content .= "Session Type: $session_type\n\n";
    $request_content .= "Message:\n$message";

    $request_id = wp_insert_post(array(
        'post_type' => 'consultancy_request',
        'post_title' => 'Consultancy Request from ' . $name . ' - ' . $session_type,
        'post_content' => $request_content,
        'post_status' => 'publish',
        'meta_input' => array(
            'consultant_name' => $name,
            'consultant_email' => $email,
            'consultant_company' => $company,
            'session_type' => $session_type,
            'consultant_message' => $message,
            'consultant_ip' => $_SERVER['REMOTE_ADDR'],
            'request_date' => current_time('mysql')
        )
    ));

    if (is_wp_error($request_id)) {
        wp_send_json_error('Failed to submit request. Please try again.');
        return;
    }

    // Send confirmation email to user
    $confirmation_subject = 'Consultancy Request Received';
    $confirmation_message = "Hi $name,\n\n";
    $confirmation_message .= "Thank you for your consultancy request! I've received your submission for a $session_type session.\n\n";
    $confirmation_message .= "I'll review your request and get back to you within 24 hours to schedule our session.\n\n";
    $confirmation_message .= "Best regards,\n[Your Name]";

    $headers = array(
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Content-Type: text/plain; charset=UTF-8'
    );

    wp_mail($email, $confirmation_subject, $confirmation_message, $headers);

    // Send notification email to admin
    $admin_subject = 'New Consultancy Request: ' . $session_type;
    $admin_message = "New consultancy request received:\n\n";
    $admin_message .= $request_content;

    wp_mail(get_option('admin_email'), $admin_subject, $admin_message, $headers);

    wp_send_json_success('Consultancy request submitted successfully! I\'ll get back to you within 24 hours.');
}
add_action('wp_ajax_submit_consultancy_request', 'personal_website_design_handle_consultancy_request');
add_action('wp_ajax_nopriv_submit_consultancy_request', 'personal_website_design_handle_consultancy_request');

/**
 * AJAX handler for book pre-registration
 */
function personal_website_design_handle_book_preregistration() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_send_json_error('Security check failed');
    }

    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email']);

    // Basic validation
    if (empty($email)) {
        wp_send_json_error('Please provide an email address');
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error('Please provide a valid email address');
        return;
    }

    // Check if email already exists
    $existing_registration = get_posts(array(
        'post_type' => 'book_preregistration',
        'meta_query' => array(
            array(
                'key' => 'preregistration_email',
                'value' => $email,
                'compare' => '='
            )
        ),
        'posts_per_page' => 1
    ));

    if (!empty($existing_registration)) {
        wp_send_json_error('This email is already pre-registered');
        return;
    }

    // Store pre-registration in database
    $display_name = $name ?: 'Anonymous';
    $registration_id = wp_insert_post(array(
        'post_type' => 'book_preregistration',
        'post_title' => 'Book Pre-registration: ' . $display_name . ' (' . $email . ')',
        'post_status' => 'publish',
        'meta_input' => array(
            'preregistration_name' => $name,
            'preregistration_email' => $email,
            'preregistration_ip' => $_SERVER['REMOTE_ADDR'],
            'preregistration_date' => current_time('mysql')
        )
    ));

    if (is_wp_error($registration_id)) {
        wp_send_json_error('Failed to pre-register. Please try again.');
        return;
    }

    // Send confirmation email
    $confirmation_subject = 'Book Pre-registration Confirmed!';
    $confirmation_message = "Hi" . ($name ? " $name" : "") . ",\n\n";
    $confirmation_message .= "Thank you for pre-registering for my upcoming book! You're now on the list to receive:\n\n";
    $confirmation_message .= "• Exclusive early access to sample chapters\n";
    $confirmation_message .= "• Launch date announcements\n";
    $confirmation_message .= "• Special pre-order pricing\n";
    $confirmation_message .= "• Behind-the-scenes content\n\n";
    $confirmation_message .= "I'll keep you updated on the book's progress and release date.\n\n";
    $confirmation_message .= "Best regards,\n[Your Name]";

    $headers = array(
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Content-Type: text/plain; charset=UTF-8'
    );

    wp_mail($email, $confirmation_subject, $confirmation_message, $headers);

    wp_send_json_success('Successfully pre-registered! Check your email for confirmation.');
}
add_action('wp_ajax_submit_book_preregistration', 'personal_website_design_handle_book_preregistration');
add_action('wp_ajax_nopriv_submit_book_preregistration', 'personal_website_design_handle_book_preregistration');

/**
 * AJAX handler for resource download
 */
function personal_website_design_handle_resource_download() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_send_json_error('Security check failed');
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $resource_id = sanitize_text_field($_POST['resource_id']);

    // Basic validation
    if (empty($name) || empty($email) || empty($resource_id)) {
        wp_send_json_error('Please fill in all required fields');
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error('Please provide a valid email address');
        return;
    }

    // Store download in database
    $download_id = wp_insert_post(array(
        'post_type' => 'resource_download',
        'post_title' => 'Download: ' . $resource_id . ' by ' . $name,
        'post_status' => 'publish',
        'meta_input' => array(
            'download_name' => $name,
            'download_email' => $email,
            'resource_id' => $resource_id,
            'download_ip' => $_SERVER['REMOTE_ADDR'],
            'download_date' => current_time('mysql')
        )
    ));

    if (is_wp_error($download_id)) {
        wp_send_json_error('Failed to process download. Please try again.');
        return;
    }

    // Send download link email
    $download_subject = 'Your Resource Download Link';
    $download_message = "Hi $name,\n\n";
    $download_message .= "Thank you for downloading our resource!\n\n";
    $download_message .= "Your download link: [Add your actual download link here]\n\n";
    $download_message .= "If you have any questions, feel free to reply to this email.\n\n";
    $download_message .= "Best regards,\n[Your Name]";

    $headers = array(
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Content-Type: text/plain; charset=UTF-8'
    );

    wp_mail($email, $download_subject, $download_message, $headers);

    wp_send_json_success('Download link sent! Check your email.');
}
add_action('wp_ajax_submit_resource_download', 'personal_website_design_handle_resource_download');
add_action('wp_ajax_nopriv_submit_resource_download', 'personal_website_design_handle_resource_download');

/**
 * Enqueue reCAPTCHA script
 */
function personal_website_design_enqueue_recaptcha() {
    wp_enqueue_script('recaptcha', 'https://www.google.com/recaptcha/api.js?onload=recaptchaCallback&render=explicit', array(), null, true);
    
    // Add callback function
    wp_add_inline_script('recaptcha', '
        window.recaptchaWidgetIds = [];
        
        function recaptchaCallback() {
            console.log("reCAPTCHA loaded successfully");
            // Render reCAPTCHA widgets
            var recaptchaElements = document.querySelectorAll(".g-recaptcha");
            recaptchaElements.forEach(function(element, index) {
                if (!element.hasAttribute("data-widget-id")) {
                    var widgetId = grecaptcha.render(element, {
                        sitekey: element.getAttribute("data-sitekey"),
                        callback: function(response) {
                            console.log("reCAPTCHA verified, response length:", response.length);
                        }
                    });
                    element.setAttribute("data-widget-id", widgetId);
                    window.recaptchaWidgetIds.push(widgetId);
                    console.log("Rendered reCAPTCHA widget ID:", widgetId);
                }
            });
        }
        
        // Fallback if reCAPTCHA fails to load
        window.addEventListener("load", function() {
            setTimeout(function() {
                if (typeof grecaptcha === "undefined") {
                    console.error("reCAPTCHA failed to load");
                    var recaptchaElements = document.querySelectorAll(".g-recaptcha");
                    recaptchaElements.forEach(function(element) {
                        element.innerHTML = "<p style=\"color: red; font-size: 12px;\">reCAPTCHA failed to load. Please refresh the page.</p>";
                    });
                } else {
                    console.log("reCAPTCHA is available, widgets:", window.recaptchaWidgetIds);
                }
            }, 3000);
        });
    ');
}
add_action('wp_enqueue_scripts', 'personal_website_design_enqueue_recaptcha');

/**
 * AJAX handler for newsletter subscription
 */
function personal_website_design_handle_newsletter_subscription() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_send_json_error('Security check failed');
    }

    // Verify reCAPTCHA
    $recaptcha_secret = get_theme_mod('recaptcha_secret_key', '');
    if (!empty($recaptcha_secret)) {
        $recaptcha_response = $_POST['recaptcha_response'] ?? '';
        
        if (empty($recaptcha_response)) {
            wp_send_json_error('Please complete the reCAPTCHA verification');
            return;
        }
        
        $verify_response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
            'body' => array(
                'secret' => $recaptcha_secret,
                'response' => $recaptcha_response,
                'remoteip' => $_SERVER['REMOTE_ADDR']
            ),
            'timeout' => 30,
        ));

        if (is_wp_error($verify_response)) {
            error_log('reCAPTCHA API Error: ' . $verify_response->get_error_message());
            wp_send_json_error('reCAPTCHA verification service temporarily unavailable. Please try again.');
            return;
        }

        $response_body = wp_remote_retrieve_body($verify_response);
        $result = json_decode($response_body, true);

        if (!$result['success']) {
            $error_codes = isset($result['error-codes']) ? implode(', ', $result['error-codes']) : 'Unknown error';
            error_log('Newsletter reCAPTCHA verification failed. Error codes: ' . $error_codes . '. Response: ' . $response_body);
            wp_send_json_error('reCAPTCHA verification failed. Error: ' . $error_codes);
            return;
        }
    }

    $email = sanitize_email($_POST['email']);
    $subscriptions = isset($_POST['subscriptions']) ? array_map('sanitize_text_field', $_POST['subscriptions']) : array();

    // Basic validation
    if (empty($email)) {
        wp_send_json_error('Please provide an email address');
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error('Please provide a valid email address');
        return;
    }

    // Check if email already exists
    $existing_subscriber = get_posts(array(
        'post_type' => 'subscriber',
        'meta_query' => array(
            array(
                'key' => 'subscriber_email',
                'value' => $email,
                'compare' => '='
            )
        ),
        'posts_per_page' => 1
    ));

    if (!empty($existing_subscriber)) {
        wp_send_json_error('This email is already subscribed');
        return;
    }

    // Create subscriber post
    $subscriber_id = wp_insert_post(array(
        'post_type' => 'subscriber',
        'post_title' => $email,
        'post_status' => 'publish',
        'meta_input' => array(
            'subscriber_email' => $email,
            'subscriber_subscriptions' => $subscriptions,
            'subscriber_ip' => $_SERVER['REMOTE_ADDR'],
            'subscriber_date' => current_time('mysql')
        )
    ));

    if (is_wp_error($subscriber_id)) {
        wp_send_json_error('Failed to subscribe. Please try again.');
        return;
    }

    // Send confirmation email
    $confirmation_subject = 'Welcome to My Newsletter!';
    $confirmation_message = "Thank you for subscribing to my newsletter!\n\n";
    $confirmation_message .= "You'll receive updates about:\n";
    foreach ($subscriptions as $sub) {
        $confirmation_message .= "- " . ucfirst($sub) . "\n";
    }
    $confirmation_message .= "\nYou can unsubscribe anytime by replying to this email.\n\n";
    $confirmation_message .= "Best regards,\nYour Name";

    $headers = array(
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Content-Type: text/plain; charset=UTF-8'
    );

    wp_mail($email, $confirmation_subject, $confirmation_message, $headers);

    wp_send_json_success('Successfully subscribed! Check your email for confirmation.');
}
add_action('wp_ajax_subscribe_newsletter', 'personal_website_design_handle_newsletter_subscription');
add_action('wp_ajax_nopriv_subscribe_newsletter', 'personal_website_design_handle_newsletter_subscription');

/**
 * Register Subscriber custom post type
 */
function personal_website_design_register_subscriber_post_type() {
    register_post_type('subscriber', array(
        'labels' => array(
            'name' => 'Subscribers',
            'singular_name' => 'Subscriber',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'personal_website_design_register_subscriber_post_type');

/**
 * Register Contact Message custom post type
 */
function personal_website_design_register_contact_post_type() {
    register_post_type('contact_message', array(
        'labels' => array(
            'name' => 'Contact Messages',
            'singular_name' => 'Contact Message',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'editor'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'personal_website_design_register_contact_post_type');

/**
 * Register Consultancy Request custom post type
 */
function personal_website_design_register_consultancy_post_type() {
    register_post_type('consultancy_request', array(
        'labels' => array(
            'name' => 'Consultancy Requests',
            'singular_name' => 'Consultancy Request',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'editor'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'personal_website_design_register_consultancy_post_type');

/**
 * Register Book Pre-registration custom post type
 */
function personal_website_design_register_book_preregistration_post_type() {
    register_post_type('book_preregistration', array(
        'labels' => array(
            'name' => 'Book Pre-registrations',
            'singular_name' => 'Book Pre-registration',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'personal_website_design_register_book_preregistration_post_type');

/**
 * Register Resource Download custom post type
 */
function personal_website_design_register_download_post_type() {
    register_post_type('resource_download', array(
        'labels' => array(
            'name' => 'Resource Downloads',
            'singular_name' => 'Resource Download',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'personal_website_design_register_download_post_type');

/**
 * Add reCAPTCHA settings to customizer
 */
function personal_website_design_customizer_recaptcha($wp_customize) {
    $wp_customize->add_section('recaptcha_settings', array(
        'title' => 'reCAPTCHA Settings',
        'priority' => 30,
    ));

    $wp_customize->add_setting('recaptcha_site_key', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('recaptcha_site_key', array(
        'label' => 'reCAPTCHA Site Key',
        'section' => 'recaptcha_settings',
        'type' => 'text',
    ));

    $wp_customize->add_setting('recaptcha_secret_key', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('recaptcha_secret_key', array(
        'label' => 'reCAPTCHA Secret Key',
        'section' => 'recaptcha_settings',
        'type' => 'password',
    ));
}
add_action('customize_register', 'personal_website_design_customizer_recaptcha');

/**
 * Debug function to check reCAPTCHA settings
 */
function debug_recaptcha_settings() {
    if (isset($_GET['debug_recaptcha'])) {
        $site_key = get_theme_mod('recaptcha_site_key', '');
        $secret_key = get_theme_mod('recaptcha_secret_key', '');
        
        echo '<h2>reCAPTCHA Debug Info</h2>';
        echo '<p>Site Key: ' . (empty($site_key) ? 'NOT SET' : 'SET (length: ' . strlen($site_key) . ')') . '</p>';
        echo '<p>Secret Key: ' . (empty($secret_key) ? 'NOT SET' : 'SET (length: ' . strlen($secret_key) . ')') . '</p>';
        echo '<p>Current Domain: ' . $_SERVER['HTTP_HOST'] . '</p>';
        exit;
    }
}
add_action('init', 'debug_recaptcha_settings');

/**
 * Custom comment display
 */
function personal_website_design_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    
    switch ($comment->comment_type) :
        case 'pingback' :
        case 'trackback' :
    ?>
    <div class="pingback">
        <p><?php _e('Pingback:', 'personal-website-design'); ?> <?php comment_author_link(); ?> <?php edit_comment_link(__('Edit', 'personal-website-design'), '<span class="edit-link">', '</span>'); ?></p>
    </div>
    <?php
            break;
        default :
    ?>
    <div <?php comment_class('flex gap-4 mb-6'); ?> id="comment-<?php comment_ID(); ?>">
        <div class="flex-shrink-0">
            <?php echo get_avatar($comment, 48, '', '', array('class' => 'w-12 h-12 rounded-full')); ?>
        </div>
        
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
                <span class="font-medium text-gray-900"><?php comment_author(); ?></span>
                <span class="text-sm text-gray-500">•</span>
                <time class="text-sm text-gray-500" datetime="<?php comment_time('c'); ?>">
                    <?php comment_time(); ?> on <?php comment_date(); ?>
                </time>
            </div>
            
            <?php if ($comment->comment_approved == '0') : ?>
                <p class="text-sm text-yellow-600 mb-2">
                    <em><?php _e('Your comment is awaiting moderation.', 'personal-website-design'); ?></em>
                </p>
            <?php endif; ?>
            
            <div class="text-gray-700 mb-2">
                <?php comment_text(); ?>
            </div>
            
            <div class="flex items-center gap-4 text-sm">
                <?php
                comment_reply_link(array_merge($args, array(
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<button class="text-blue-600 hover:text-blue-800 transition-colors">',
                    'after'     => '</button>',
                )));
                ?>
                
                <?php edit_comment_link(__('Edit', 'personal-website-design'), '<span class="text-gray-500 hover:text-gray-700 transition-colors">', '</span>'); ?>
            </div>
        </div>
    </div>
    <?php
            break;
    endswitch;
}
/**
 * Customize WordPress Admin
 */
function my_theme_customizer($wp_customize) {
    // Hero Section
    $wp_customize->add_section('hero_section', array(
        'title' => 'Hero Section',
        'priority' => 30,
    ));

    $wp_customize->add_setting('hero_title', array(
        'default' => 'Building Bridges Between Technology and Humanity',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_title', array(
        'label' => 'Hero Title',
        'section' => 'hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_description', array(
        'default' => 'Technology strategist, blockchain advocate, and author exploring the future of human-centered innovation.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('hero_description', array(
        'label' => 'Hero Description',
        'section' => 'hero_section',
        'type' => 'textarea',
    ));

    // About Page Section
    $wp_customize->add_section('about_section', array(
        'title' => 'About Page',
        'priority' => 35,
    ));

    $wp_customize->add_setting('about_hero_title', array(
        'default' => 'Building Bridges Between Technology and Humanity',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_hero_title', array(
        'label' => 'About Hero Title',
        'section' => 'about_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('about_hero_description', array(
        'default' => 'I am a technology strategist, blockchain enthusiast, and AI advocate dedicated to ensuring that emerging technologies serve humanity, not the other way around.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('about_hero_description', array(
        'label' => 'About Hero Description',
        'section' => 'about_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('about_hero_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_hero_image', array(
        'label' => 'About Hero Image',
        'section' => 'about_section',
    )));

    // Stats
    for ($i = 1; $i <= 4; $i++) {
        $defaults = array('12+', '150+', '100+', '98%');
        $labels = array('Years of Experience', 'Projects Delivered', 'Speaking Engagements', 'Client Satisfaction');
        
        $wp_customize->add_setting("about_stat_{$i}_value", array(
            'default' => $defaults[$i-1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("about_stat_{$i}_value", array(
            'label' => "Stat {$i} Value",
            'section' => 'about_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("about_stat_{$i}_label", array(
            'default' => $labels[$i-1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("about_stat_{$i}_label", array(
            'label' => "Stat {$i} Label",
            'section' => 'about_section',
            'type' => 'text',
        ));
    }

    // Links Page Section
    $wp_customize->add_section('links_section', array(
        'title' => 'Links Hub Page',
        'priority' => 40,
    ));

    $wp_customize->add_setting('links_name', array(
        'default' => get_bloginfo('name'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('links_name', array(
        'label' => 'Display Name',
        'section' => 'links_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('links_tagline', array(
        'default' => 'Author | Tech Consultant | Future Builder',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('links_tagline', array(
        'label' => 'Tagline',
        'section' => 'links_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('links_bio', array(
        'default' => 'I help organizations navigate the intersection of AI, blockchain, and human-centered technology. Author of "The Human Algorithm" and passionate about building a more inclusive digital future.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('links_bio', array(
        'label' => 'Bio',
        'section' => 'links_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('links_profile_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'links_profile_image', array(
        'label' => 'Profile Image',
        'section' => 'links_section',
    )));

    // Social Media Section
    $wp_customize->add_section('social_media', array(
        'title' => 'Social Media',
        'priority' => 45,
    ));

    $social_platforms = array(
        'twitter' => 'Twitter',
        'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube',
        'instagram' => 'Instagram',
        'github' => 'GitHub',
        'facebook' => 'Facebook'
    );

    foreach ($social_platforms as $platform => $label) {
        $wp_customize->add_setting("social_{$platform}", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("social_{$platform}", array(
            'label' => "{$label} URL",
            'section' => 'social_media',
            'type' => 'url',
        ));
    }
}
add_action('customize_register', 'my_theme_customizer');

/**
 * Resource Management Functions
 */

/**
 * Add Resource Meta Boxes
 */
function add_resource_meta_boxes() {
    add_meta_box(
        'resource_details',
        'Resource Details',
        'resource_details_callback',
        'resource', // Custom post type for resources
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_resource_meta_boxes');

/**
 * Resource Details Meta Box Callback
 */
function resource_details_callback($post) {
    // Add nonce for security
    wp_nonce_field(basename(__FILE__), 'resource_nonce');
    
    // Get current values
    $pages = get_post_meta($post->ID, 'resource_pages', true);
    $size = get_post_meta($post->ID, 'resource_size', true);
    $file_url = get_post_meta($post->ID, 'resource_file_url', true);
    $headlines = get_post_meta($post->ID, 'resource_headlines', true);
    $target_audience = get_post_meta($post->ID, 'resource_target_audience', true);
    
    // Get current category from taxonomy
    $current_terms = wp_get_object_terms($post->ID, 'resource_category');
    $current_category = !empty($current_terms) ? $current_terms[0]->slug : '';
    
    ?>
    <div class="resource-meta-box">
        <style>
            .resource-meta-box { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
            .resource-meta-box table.form-table th { width: 150px; font-weight: 600; color: #1e40af; }
            .resource-meta-box .form-table input, .resource-meta-box .form-table select { width: 100%; max-width: 400px; }
            .resource-meta-box .headline-row { margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
            .resource-meta-box .add-headline-btn { background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; }
            .resource-meta-box .remove-headline-btn { background: #ef4444; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; }
        </style>
        
        <table class="form-table">
            <tr>
                <th><label for="resource_category_select">Category</label></th>
                <td>
                    <?php
                    $terms = get_terms(array(
                        'taxonomy' => 'resource_category',
                        'hide_empty' => false,
                    ));
                    
                    if ($terms && !is_wp_error($terms)) {
                        echo '<select name="resource_category_select" id="resource_category_select">';
                        echo '<option value="">Select a category...</option>';
                        foreach ($terms as $term) {
                            $selected = selected($current_category, $term->slug, false);
                            echo '<option value="' . esc_attr($term->slug) . '"' . $selected . '>' . esc_html($term->name) . '</option>';
                        }
                        echo '</select>';
                    } else {
                        echo '<p>No categories found. Please create some resource categories first.</p>';
                    }
                    ?>
                    <p class="description">Choose the type of resource this is.</p>
                </td>
            </tr>
            <tr>
                <th><label for="resource_pages">Pages</label></th>
                <td>
                    <input type="number" name="resource_pages" id="resource_pages" value="<?php echo esc_attr($pages); ?>" min="1" placeholder="45" />
                    <p class="description">Number of pages in the resource.</p>
                </td>
            </tr>
            <tr>
                <th><label for="resource_size">File Size</label></th>
                <td>
                    <input type="text" name="resource_size" id="resource_size" value="<?php echo esc_attr($size); ?>" placeholder="e.g., 2.1 MB" />
                    <p class="description">File size of the downloadable resource.</p>
                </td>
            </tr>
            <tr>
                <th><label for="resource_file_url">Download URL</label></th>
                <td>
                    <input type="url" name="resource_file_url" id="resource_file_url" value="<?php echo esc_attr($file_url); ?>" placeholder="https://example.com/file.pdf" />
                    <p class="description">Direct link to the downloadable file.</p>
                </td>
            </tr>
            <tr>
                <th><label for="resource_headlines">Key Headlines</label></th>
                <td>
                    <div id="headlines-container">
                        <?php 
                        if (is_array($headlines) && !empty($headlines)) {
                            foreach ($headlines as $index => $headline) {
                                echo '<div class="headline-row">';
                                echo '<input type="text" name="resource_headlines[]" value="' . esc_attr($headline) . '" placeholder="Enter a compelling headline..." />';
                                echo '<button type="button" class="remove-headline-btn" onclick="removeHeadline(this)">Remove</button>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="headline-row">';
                            echo '<input type="text" name="resource_headlines[]" value="" placeholder="Strategic framework for enterprise implementation" />';
                            echo '<button type="button" class="remove-headline-btn" onclick="removeHeadline(this)">Remove</button>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                    <button type="button" class="add-headline-btn" onclick="addHeadline()">+ Add Headline</button>
                    <p class="description">Add compelling headlines that describe what's inside the resource.</p>
                </td>
            </tr>
            <tr>
                <th><label for="resource_target_audience">Target Audience</label></th>
                <td>
                    <div id="target-audience-container">
                        <?php 
                        if (is_array($target_audience) && !empty($target_audience)) {
                            foreach ($target_audience as $index => $role) {
                                echo '<div class="headline-row">';
                                echo '<input type="text" name="resource_target_audience[]" value="' . esc_attr($role) . '" placeholder="e.g., CTOs & Technology Leaders" />';
                                echo '<button type="button" class="remove-headline-btn" onclick="removeTargetRole(this)">Remove</button>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="headline-row">';
                            echo '<input type="text" name="resource_target_audience[]" value="" placeholder="e.g., CTOs & Technology Leaders" />';
                            echo '<button type="button" class="remove-headline-btn" onclick="removeTargetRole(this)">Remove</button>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                    <button type="button" class="add-headline-btn" onclick="addTargetRole()">+ Add Role</button>
                    <p class="description">Specify who should read this resource (e.g., job titles, roles).</p>
                </td>
            </tr>
        </table>
        
        <script>
        function addHeadline() {
            const container = document.getElementById('headlines-container');
            const div = document.createElement('div');
            div.className = 'headline-row';
            div.innerHTML = '<input type="text" name="resource_headlines[]" value="" placeholder="Enter a compelling headline..." /><button type="button" class="remove-headline-btn" onclick="removeHeadline(this)">Remove</button>';
            container.appendChild(div);
        }
        function removeHeadline(button) {
            button.parentElement.remove();
        }
        function addTargetRole() {
            const container = document.getElementById('target-audience-container');
            const div = document.createElement('div');
            div.className = 'headline-row';
            div.innerHTML = '<input type="text" name="resource_target_audience[]" value="" placeholder="e.g., CTOs & Technology Leaders" /><button type="button" class="remove-headline-btn" onclick="removeTargetRole(this)">Remove</button>';
            container.appendChild(div);
        }
        function removeTargetRole(button) {
            button.parentElement.remove();
        }
        </script>
    </div>
    <?php
}

/**
 * Save Resource Meta Data
 */
function save_resource_meta($post_id) {
    // Verify nonce
    if (!isset($_POST['resource_nonce']) || !wp_verify_nonce($_POST['resource_nonce'], basename(__FILE__))) {
        return $post_id;
    }
    
    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return $post_id;
    }
    
    // Don't save during autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }
    
    // Save category to taxonomy
    if (isset($_POST['resource_category_select']) && !empty($_POST['resource_category_select'])) {
        $category_slug = sanitize_text_field($_POST['resource_category_select']);
        $term = get_term_by('slug', $category_slug, 'resource_category');
        if ($term) {
            wp_set_object_terms($post_id, array($term->term_id), 'resource_category');
        }
    }
    
    // Save meta fields
    $fields = array('resource_pages', 'resource_size', 'resource_file_url');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    // Save headlines array
    if (isset($_POST['resource_headlines'])) {
        $headlines = array_filter($_POST['resource_headlines'], function($headline) {
            return !empty(trim($headline));
        });
        update_post_meta($post_id, 'resource_headlines', array_map('sanitize_text_field', $headlines));
    }
    
    // Save target audience array
    if (isset($_POST['resource_target_audience'])) {
        $target_audience = array_filter($_POST['resource_target_audience'], function($role) {
            return !empty(trim($role));
        });
        update_post_meta($post_id, 'resource_target_audience', array_map('sanitize_text_field', $target_audience));
    }
}
add_action('save_post', 'save_resource_meta');

/**
 * Handle Resource Download AJAX
 */
function handle_resource_download() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'personal_website_nonce')) {
        wp_die('Security check failed');
    }
    
    $resource_id = intval($_POST['resource_id']);
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $role = sanitize_text_field($_POST['role']);
    $organization = sanitize_text_field($_POST['organization']);
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($role) || empty($organization)) {
        wp_send_json_error('Please fill in all required fields.');
    }
    
    // Log download (you can extend this to save to database, send to CRM, etc.)
    error_log("Resource Download: {$name} ({$email}) from {$organization} downloaded resource {$resource_id}");
    
    // Get file URL
    $file_url = get_post_meta($resource_id, 'resource_file_url', true);
    
    if (empty($file_url)) {
        wp_send_json_error('Download file not found.');
    }
    
    // You can add email notifications, CRM integration, etc. here
    
    wp_send_json_success(array(
        'message' => 'Thank you! Your download will start shortly.',
        'file_url' => $file_url
    ));
}
add_action('wp_ajax_resource_download', 'handle_resource_download');
add_action('wp_ajax_nopriv_resource_download', 'handle_resource_download');

/**
 * Add Resources Page to Admin Menu
 */
function add_resources_admin_page() {
    add_submenu_page(
        'edit.php',
        'Resource Setup Guide',
        'Setup Guide',
        'manage_options',
        'resource-setup-guide',
        'display_resource_setup_guide'
    );
}
add_action('admin_menu', 'add_resources_admin_page');

/**
 * Display Resource Setup Guide
 */
function display_resource_setup_guide() {
    $guide_file = get_template_directory() . '/RESOURCE-SETUP-GUIDE.md';
    if (file_exists($guide_file)) {
        $content = file_get_contents($guide_file);
        $content = nl2br(esc_html($content));
        echo '<div class="wrap">';
        echo '<h1>Resource Setup Guide</h1>';
        echo '<div style="background: white; padding: 20px; margin-top: 20px;">';
        echo $content;
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="wrap">';
        echo '<h1>Resource Setup Guide</h1>';
        echo '<p>Setup guide not found. Please check the RESOURCE-SETUP-GUIDE.md file in your theme directory.</p>';
        echo '</div>';
    }
}
