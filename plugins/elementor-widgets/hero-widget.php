<?php
if (!defined('ABSPATH')) {
    exit;
}

class RJ_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'rj_hero_section';
    }

    public function get_title() {
        return 'RJ Hero Section';
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return ['general'];
    }

    /**
     * Elementor controls — these appear in the left panel when editing
     */
    protected function register_controls() {

        // Content Tab
        $this->start_controls_section('content_section', [
            'label' => 'Content',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('badge_text', [
            'label'   => 'Badge Text',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Bridging Technology & Humanity',
        ]);

        $this->add_control('title', [
            'label'   => 'Title',
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Navigating the Future of<br>AI & Emerging Tech',
        ]);

        $this->add_control('subtitle', [
            'label'   => 'Subtitle',
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Expert insights on blockchain, artificial intelligence, and the technologies shaping tomorrow — with a human touch.',
        ]);

        $this->add_control('primary_button_text', [
            'label'   => 'Primary Button Text',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Explore Resources',
        ]);

        $this->add_control('primary_button_url', [
            'label'   => 'Primary Button URL',
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => ['url' => '/resources'],
        ]);

        $this->add_control('secondary_button_text', [
            'label'   => 'Secondary Button Text',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Get in Touch',
        ]);

        $this->add_control('secondary_button_url', [
            'label'   => 'Secondary Button URL',
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => ['url' => '/#contact'],
        ]);

        $this->end_controls_section();

        // Style Tab — Background
        $this->start_controls_section('style_section', [
            'label' => 'Background',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('bg_color_1', [
            'label'   => 'Gradient Start Color',
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#0A2463',
        ]);

        $this->add_control('bg_color_2', [
            'label'   => 'Gradient Middle Color',
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#7B2CBF',
        ]);

        $this->add_control('bg_color_3', [
            'label'   => 'Gradient End Color',
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#0A2463',
        ]);

        $this->add_control('subtitle_color', [
            'label'   => 'Subtitle Color',
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#F77F00',
        ]);

        $this->add_control('primary_button_color', [
            'label'   => 'Primary Button Color',
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#FF6B35',
        ]);

        $this->end_controls_section();

        // Animation Tab
        $this->start_controls_section('animation_section', [
            'label' => 'Animation',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('enable_animation', [
            'label'        => 'Enable Animations',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => 'Yes',
            'label_off'    => 'No',
            'return_value' => 'yes',
            'default'      => 'yes',
        ]);

        $this->add_control('animation_style', [
            'label'   => 'Animation Style',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'fade-up',
            'options' => [
                'fade-up'    => 'Fade Up',
                'fade-in'    => 'Fade In',
                'slide-up'   => 'Slide Up',
                'zoom-in'    => 'Zoom In',
            ],
            'condition' => ['enable_animation' => 'yes'],
        ]);

        $this->add_control('animation_speed', [
            'label'   => 'Speed (ms)',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 800,
            'min'     => 200,
            'max'     => 2000,
            'step'    => 100,
            'condition' => ['enable_animation' => 'yes'],
        ]);

        $this->add_control('animation_stagger', [
            'label'   => 'Stagger Delay (ms)',
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 200,
            'min'     => 50,
            'max'     => 500,
            'step'    => 50,
            'condition' => ['enable_animation' => 'yes'],
        ]);

        $this->end_controls_section();
    }

    /**
     * Render — your exact existing HTML, but with editable values
     */
    protected function render() {
        $s = $this->get_settings_for_display();
        $primary_url = $s['primary_button_url']['url'] ?? '/resources';
        $secondary_url = $s['secondary_button_url']['url'] ?? '/#contact';
        $bg1 = esc_attr($s['bg_color_1'] ?? '#0A2463');
        $bg2 = esc_attr($s['bg_color_2'] ?? '#7B2CBF');
        $bg3 = esc_attr($s['bg_color_3'] ?? '#0A2463');
        $subtitle_color = esc_attr($s['subtitle_color'] ?? '#F77F00');
        $btn_color = esc_attr($s['primary_button_color'] ?? '#FF6B35');

        // Animation settings
        $animate = ($s['enable_animation'] ?? 'yes') === 'yes';
        $anim_style = $s['animation_style'] ?? 'fade-up';
        $speed = intval($s['animation_speed'] ?? 800);
        $stagger = intval($s['animation_stagger'] ?? 200);

        // CSS keyframes per animation style
        $keyframes = [
            'fade-up'  => ['from' => 'opacity:0;transform:translateY(40px)', 'to' => 'opacity:1;transform:translateY(0)'],
            'fade-in'  => ['from' => 'opacity:0', 'to' => 'opacity:1'],
            'slide-up' => ['from' => 'opacity:0;transform:translateY(80px)', 'to' => 'opacity:1;transform:translateY(0)'],
            'zoom-in'  => ['from' => 'opacity:0;transform:scale(0.8)', 'to' => 'opacity:1;transform:scale(1)'],
        ];
        $kf = $keyframes[$anim_style] ?? $keyframes['fade-up'];
        $uid = 'rj-hero-' . $this->get_id();
        ?>

        <?php if ($animate) : ?>
        <style>
            @keyframes <?php echo $uid; ?>-enter {
                from { <?php echo $kf['from']; ?> }
                to { <?php echo $kf['to']; ?> }
            }
            .<?php echo $uid; ?>-anim {
                opacity: 0;
                animation: <?php echo $uid; ?>-enter <?php echo $speed; ?>ms ease-out forwards;
            }
            .<?php echo $uid; ?>-d1 { animation-delay: 0ms; }
            .<?php echo $uid; ?>-d2 { animation-delay: <?php echo $stagger; ?>ms; }
            .<?php echo $uid; ?>-d3 { animation-delay: <?php echo $stagger * 2; ?>ms; }
            .<?php echo $uid; ?>-d4 { animation-delay: <?php echo $stagger * 3; ?>ms; }
            .<?php echo $uid; ?>-d5 { animation-delay: <?php echo $stagger * 4; ?>ms; }
        </style>
        <?php endif; ?>

        <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden">
            <!-- Background gradient -->
            <div class="absolute inset-0 w-full h-full"
                 style="background: linear-gradient(135deg, <?php echo $bg1; ?> 0%, <?php echo $bg2; ?> 50%, <?php echo $bg3; ?> 100%);">
            </div>
            <canvas class="absolute inset-0 w-full h-full" width="804" height="909"></canvas>
            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="flex justify-center mb-6 <?php echo $animate ? "{$uid}-anim {$uid}-d1" : ''; ?>">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full backdrop-blur-sm" style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles text-white" aria-hidden="true">
                            <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                            <path d="M20 2v4"></path>
                            <path d="M22 4h-4"></path>
                            <circle cx="4" cy="20" r="2"></circle>
                        </svg>
                        <span class="text-sm text-white"><?php echo esc_html($s['badge_text']); ?></span>
                    </div>
                </div>
                <h1 class="text-white mb-6 text-4xl sm:text-5xl md:text-6xl lg:text-7xl tracking-tight <?php echo $animate ? "{$uid}-anim {$uid}-d2" : ''; ?>">
                    <?php echo wp_kses_post($s['title']); ?>
                </h1>
                <p class="text-xl sm:text-2xl mb-10 max-w-3xl mx-auto <?php echo $animate ? "{$uid}-anim {$uid}-d3" : ''; ?>" style="color: <?php echo $subtitle_color; ?>;">
                    <?php echo esc_html($s['subtitle']); ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center <?php echo $animate ? "{$uid}-anim {$uid}-d4" : ''; ?>">
                    <a href="<?php echo esc_url($primary_url); ?>" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium rounded-md group transition-all text-lg px-8 py-4" style="background-color: <?php echo $btn_color; ?>; color: white;">
                        <?php echo esc_html($s['primary_button_text']); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right ml-2 group-hover:translate-x-1 transition-transform" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="<?php echo esc_url($secondary_url); ?>" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all rounded-md text-lg px-8 py-4" style="border: 1px solid white; color: white; background-color: rgba(255, 255, 255, 0.1);">
                        <?php echo esc_html($s['secondary_button_text']); ?>
                    </a>
                </div>
                <div class="mt-16 <?php echo $animate ? "{$uid}-anim {$uid}-d5" : ''; ?>">
                    <div class="animate-bounce" style="color: white;">
                        <svg class="w-6 h-6 mx-auto" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
