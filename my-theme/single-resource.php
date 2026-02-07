<?php
/**
 * Template for displaying single resource posts as premium lead magnets
 * 
 * @package Personal_Website_Design
 */

// Don't use get_header() - we need full width layout
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Navigation -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent" id="main-navigation">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo/Brand -->
            <div class="cursor-pointer" onclick="window.location.href='<?php echo esc_url(home_url('/')); ?>'">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="tracking-tight nav-logo text-white transition-colors duration-300">
                        <?php bloginfo('name'); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8" id="desktop-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location'  => 'primary',
                    'menu_class'      => 'nav-menu',
                    'container'       => false,
                    'fallback_cb'     => 'personal_website_design_fallback_menu',
                    'walker'          => new Personal_Website_Design_Nav_Walker(),
                ));
                ?>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>" 
                   class="inline-flex items-center px-6 py-3 rounded-lg text-white transition-all hover:opacity-90"
                   style="background-color: var(--sunset-orange);"
                   onmouseover="this.style.backgroundColor='var(--deep-tech-blue)'"
                   onmouseout="this.style.backgroundColor='var(--sunset-orange)'">
                    Get in Touch
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden mobile-menu-button text-white transition-colors duration-300" 
                    id="mobile-menu-button"
                    aria-expanded="false"
                    aria-controls="mobile-menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden bg-white/95 backdrop-blur-md mobile-menu hidden" id="mobile-menu">
        <div class="px-4 pt-2 pb-4 space-y-3">
            <?php
            wp_nav_menu(array(
                'theme_location'  => 'primary',
                'menu_class'      => 'mobile-nav-menu',
                'container'       => false,
                'fallback_cb'     => 'personal_website_design_mobile_fallback_menu',
                'walker'          => new Personal_Website_Design_Mobile_Nav_Walker(),
            ));
            ?>
            <a href="<?php echo esc_url(home_url('/#contact')); ?>" 
               class="block w-full text-center py-3 px-4 rounded-lg text-white"
               style="background-color: var(--sunset-orange);">
                Get in Touch
            </a>
        </div>
    </div>
</nav>

<script>
    // Navigation scroll effect
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('main-navigation');
        const navLogo = document.querySelector('.nav-logo');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const navLinks = document.querySelectorAll('#desktop-nav a:not(.inline-flex)');
        
        if (window.scrollY > 50) {
            nav.classList.remove('bg-transparent');
            nav.classList.add('bg-white/90', 'backdrop-blur-md', 'shadow-lg');
            
            if (navLogo) {
                navLogo.classList.remove('text-white');
                navLogo.classList.add('text-gray-900');
            }
            if (mobileMenuButton) {
                mobileMenuButton.classList.remove('text-white');
                mobileMenuButton.classList.add('text-gray-900');
            }
            navLinks.forEach(link => {
                link.style.color = 'var(--deep-tech-blue)';
            });
        } else {
            nav.classList.add('bg-transparent');
            nav.classList.remove('bg-white/90', 'backdrop-blur-md', 'shadow-lg');
            
            if (navLogo) {
                navLogo.classList.remove('text-gray-900');
                navLogo.classList.add('text-white');
            }
            if (mobileMenuButton) {
                mobileMenuButton.classList.remove('text-gray-900');
                mobileMenuButton.classList.add('text-white');
            }
            navLinks.forEach(link => {
                link.style.color = 'white';
            });
        }
    });

    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
                mobileMenu.classList.toggle('hidden');
            });
        }
    });
</script>

<?php

// Start the WordPress loop
while (have_posts()) : the_post();

// Get resource data from custom post type
$resource_pages = get_post_meta(get_the_ID(), 'resource_pages', true) ?: '45';
$resource_size = get_post_meta(get_the_ID(), 'resource_size', true) ?: '3.2 MB';
$resource_description = get_post_meta(get_the_ID(), 'resource_description', true) ?: '';
$resource_headlines = get_post_meta(get_the_ID(), 'resource_headlines', true) ?: [];
$resource_benefits = get_post_meta(get_the_ID(), 'resource_benefits', true) ?: '';
$form_title = get_post_meta(get_the_ID(), 'form_title', true) ?: 'Get Instant Access';
$form_subtitle = get_post_meta(get_the_ID(), 'form_subtitle', true) ?: 'Join 500+ industry leaders who\'ve downloaded this resource';
$publish_date = get_the_date('F Y');

// Get category from taxonomy
$terms = wp_get_object_terms(get_the_ID(), 'resource_category');
$resource_category = !empty($terms) ? $terms[0]->slug : 'whitepaper';
$category_name = !empty($terms) ? $terms[0]->name : 'Whitepaper';

// Category configuration matching your theme colors
$category_config = [
    'whitepapers' => [
        'color' => 'var(--electric-cyan)',
        'label' => 'Premium Whitepaper',
        'icon' => 'M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z'
    ],
    'industry-surveys' => [
        'color' => 'var(--warm-ember)',
        'label' => 'Industry Survey',
        'icon' => 'M22,21H2V3H4V19H6V17H10V19H12V16H16V19H18V17H22V21Z'
    ],
    'market-intelligence' => [
        'color' => 'var(--neural-purple)',
        'label' => 'Market Intelligence',
        'icon' => 'M16,6L18.29,8.29L13.41,13.17L9.41,9.17L2,16.59L3.41,18L9.41,12L13.41,16L19.71,9.71L22,12V6H16Z'
    ],
    'future-insights' => [
        'color' => 'var(--sunset-orange)',
        'label' => 'Future Insights',
        'icon' => 'M11,4H13V16L18.5,10.5L19.92,11.92L12,19.84L4.08,11.92L5.5,10.5L11,16V4Z'
    ],
    'case-studies' => [
        'color' => 'var(--electric-cyan)',
        'label' => 'Case Study',
        'icon' => 'M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z'
    ],
    'implementation-guides' => [
        'color' => 'var(--neural-purple)',
        'label' => 'Implementation Guide',
        'icon' => 'M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z'
    ]
];

$category_data = $category_config[$resource_category] ?? $category_config['whitepapers'];

// Get headlines array - it's already an array from the meta field
$headlines_array = is_array($resource_headlines) ? array_filter($resource_headlines) : [];

// Get target audience array
$resource_target_audience = get_post_meta(get_the_ID(), 'resource_target_audience', true);
$target_audience_array = is_array($resource_target_audience) ? array_filter($resource_target_audience) : [];
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="py-16 relative overflow-hidden" style="background: linear-gradient(135deg, var(--deep-tech-blue), var(--neural-purple));">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Back Navigation -->
            <button class="inline-flex items-center text-white hover:bg-white/10 mb-6 px-4 py-2 rounded-md transition-all" onclick="window.location.href='<?php echo get_post_type_archive_link('resource'); ?>'">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l-7-7 7-7"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5"></path>
                </svg>
                Back to Resources
            </button>

            <!-- Metadata Badges Row -->
            <div class="flex items-center gap-3 mb-6">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium text-white" style="background: <?php echo $category_data['color']; ?>;">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9H8"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 13H8"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17H8"></path>
                    </svg>
                    <?php echo esc_html($category_name); ?>
                </span>
                <span class="text-white/70">•</span>
                <span class="text-white/90"><?php echo esc_html($resource_pages); ?> pages</span>
                <span class="text-white/70">•</span>
                <span class="text-white/90"><?php echo esc_html($publish_date); ?></span>
            </div>

            <!-- Title -->
            <h1 class="text-white mb-4 text-4xl sm:text-5xl lg:text-6xl tracking-tight max-w-4xl">
                <?php the_title(); ?>
            </h1>
            
            <!-- Description -->
            <?php 
            $description = $resource_description ?: get_the_excerpt();
            if (empty($description)) {
                $description = wp_trim_words(get_the_content(), 30, '...');
            }
            if (!empty($description)) : ?>
            <p class="text-white/90 text-xl mb-8 max-w-3xl">
                <?php echo esc_html($description); ?>
            </p>
            <?php endif; ?>

            <!-- Info Icons Row -->
            <div class="flex flex-wrap gap-4">
                <div class="flex items-center gap-2 text-white/90">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                    </svg>
                    <span><?php echo esc_html($resource_size); ?> PDF</span>
                </div>
                <div class="flex items-center gap-2 text-white/90">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 2v4"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 2v4"></path>
                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18"></path>
                    </svg>
                    <span>Updated <?php echo esc_html($publish_date); ?></span>
                </div>
                <div class="flex items-center gap-2 text-white/90">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15V3"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7 10 5 5 5-5"></path>
                    </svg>
                    <span>Instant Download</span>
                </div>
            </div>

        </div>
    </section>

    <!-- Main Content -->
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Left Column - Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- What's Inside -->
                    <?php if (!empty($headlines_array)) : ?>
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                        <h2 class="text-2xl font-bold mb-2" style="color: var(--deep-tech-blue);">What's Inside</h2>
                        <p class="text-gray-600 mb-6">Key topics and insights covered in this resource</p>

                        <div class="space-y-3">
                            <?php foreach ($headlines_array as $headline) : ?>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-gray-700"><?php echo esc_html($headline); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Key Statistics & Insights -->
                    <?php 
                    /**
                     * CHARTS: Use Graphina (Elementor) or Chart Block (Gutenberg)
                     * 
                     * OPTION 1 - Graphina (Recommended, 20+ FREE chart types):
                     * 1. Install "Elementor" plugin (free)
                     * 2. Install "Graphina – Charts and Graphs For Elementor" plugin (free)
                     * 3. Create charts using Elementor editor
                     * 4. Save as Elementor template or use directly in page
                     * 5. Use do_shortcode() or Elementor template shortcode below
                     * 
                     * Chart types available FREE: Line, Bar, Pie, Donut, Area, Column, Radial, 
                     * Radar, Bubble, Polar, Heatmap, Timeline, Counter, and MORE!
                     * 
                     * OPTION 2 - Chart Block (Gutenberg native):
                     * 1. Install "Chart Block" plugin
                     * 2. Add Chart Block in Gutenberg editor
                     * 3. Chart types: Line, Bar, Pie, Doughnut, Radar, Polar
                     * 
                     * Example usage:
                     * <?php echo do_shortcode('[elementor-template id="123"]'); ?>
                     * 
                     * Uncomment the section below and add your Elementor template or chart:
                     */
                    ?>
                    <?php /* 
                    <div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
                        <div data-slot="card-header" class="@container/card-header grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6">
                            <h4 data-slot="card-title" class="leading-none" style="color: var(--deep-tech-blue);">
                                Key Statistics &amp; Insights
                            </h4>
                            <p data-slot="card-description" class="text-muted-foreground">
                                Data-driven insights from our research
                            </p>
                        </div>

                        <div data-slot="card-content" class="px-6 [&:last-child]:pb-6 space-y-8">
                            <!-- Add your Elementor template or Chart Block here -->
                            <!-- Graphina Example: <?php echo do_shortcode('[elementor-template id="123"]'); ?> -->
                        </div>
                    </div>
                    */ ?>

                    <!-- Who Should Read This -->
                    <?php if (!empty($target_audience_array)) : ?>
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                        <h2 class="text-2xl font-bold mb-6" style="color: var(--deep-tech-blue);">Who Should Read This</h2>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <?php foreach ($target_audience_array as $role) : ?>
                            <div class="flex items-center gap-2 text-gray-700">
                                <svg class="w-4 h-4" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                <span><?php echo esc_html($role); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <!-- Right Column - Download Form -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        <!-- Download Form Card -->
                        <div class="bg-white rounded-xl border shadow-xl">
                            <div class="px-6 pt-6">
                                <h4 class="leading-none mb-1.5" style="color: var(--deep-tech-blue);">Download This Resource</h4>
                                <p class="text-sm text-gray-600">Fill in your details to get instant access</p>
                            </div>
                            <div class="px-6 pb-6">
                                <form id="premium-lead-form" class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium mb-1.5">Full Name *</label>
                                    <input type="text" id="name" name="name" required 
                                           class="w-full px-3 py-2 h-9 bg-white border border-gray-300 rounded-md text-sm transition-all outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50" 
                                           placeholder="John Doe">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium mb-1.5">Email Address *</label>
                                    <input type="email" id="email" name="email" required 
                                           class="w-full px-3 py-2 h-9 bg-white border border-gray-300 rounded-md text-sm transition-all outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50" 
                                           placeholder="john@company.com">
                                </div>

                                <div>
                                    <label for="role" class="block text-sm font-medium mb-1.5">Your Role *</label>
                                    <select id="role" name="role" required 
                                            class="w-full px-3 py-2 h-9 bg-white border border-gray-300 rounded-md text-sm transition-all outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50">
                                        <option value="">Select your role</option>
                                        <option value="cto">CTO / Technology Leader</option>
                                        <option value="ceo">CEO / Founder</option>
                                        <option value="product">Product Manager</option>
                                        <option value="innovation">Innovation Manager</option>
                                        <option value="consultant">Consultant</option>
                                        <option value="developer">Developer</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="organization" class="block text-sm font-medium mb-1.5">Organization *</label>
                                    <input type="text" id="organization" name="organization" required 
                                           class="w-full px-3 py-2 h-9 bg-white border border-gray-300 rounded-md text-sm transition-all outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50" 
                                           placeholder="Company name">
                                </div>

                                <div class="h-px bg-gray-200 my-4"></div>

                                <button type="submit" 
                                        class="w-full h-10 text-white font-medium rounded-md text-sm transition-all inline-flex items-center justify-center gap-2" 
                                        style="background: var(--sunset-orange);"
                                        onmouseover="this.style.background='var(--deep-tech-blue)'"
                                        onmouseout="this.style.background='var(--sunset-orange)'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15V3"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7 10 5 5 5-5"></path>
                                    </svg>
                                    Download Now
                                </button>

                                    <p class="text-xs text-gray-500 text-center">
                                        By downloading, you agree to receive occasional emails about our resources and services. You can unsubscribe anytime.
                                    </p>
                                </form>
                            </div>
                        </div>

                        <!-- Quick Info Card -->
                        <div class="bg-white rounded-xl border mt-4">
                            <div class="px-6 pt-6 pb-6">
                                <div class="space-y-3 text-sm">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-4 h-4" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                        </svg>
                                        <span><?php echo esc_html($resource_pages); ?> pages of insights</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-4 h-4" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15V3"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7 10 5 5 5-5"></path>
                                        </svg>
                                        <span>Instant PDF download</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-4 h-4" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 12 2 2 4-4"></path>
                                        </svg>
                                        <span>100% free, no payment required</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-4 h-4" style="color: <?php echo $category_data['color']; ?>;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6h4"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 10h4"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14h4"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 18h4"></path>
                                        </svg>
                                        <span>Trusted by 500+ organizations</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Form submission handling
document.getElementById('premium-lead-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        role: document.getElementById('role').value,
        company: document.getElementById('company').value,
        resource: '<?php echo esc_js(get_the_title()); ?>',
        resource_id: <?php echo get_the_ID(); ?>
    };
    
    // Show success message (you can integrate with your email marketing service here)
    alert('Thank you! Your download will begin shortly.');
    console.log('Form submitted:', formData);
    
    // Here you would typically:
    // 1. Send data to your email marketing service (Mailchimp, ConvertKit, etc.)
    // 2. Trigger the PDF download
    // 3. Redirect to thank you page
});

// Form field animations
document.querySelectorAll('input, select').forEach(field => {
    field.addEventListener('focus', function() {
        this.style.transform = 'scale(1.02)';
        this.style.transition = 'transform 0.2s ease';
    });
    
    field.addEventListener('blur', function() {
        this.style.transform = 'scale(1)';
    });
});
</script>

<?php endwhile; // End of the loop ?>

<?php wp_footer(); ?>
</body>
</html>
