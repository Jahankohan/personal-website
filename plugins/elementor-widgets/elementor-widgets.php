<?php
/**
 * Plugin Name: RJ Elementor Widgets
 * Description: Custom Elementor widgets for Reza Jahankohan personal site
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('plugins_loaded', function () {

    if (!did_action('elementor/loaded')) {
        return;
    }

    add_action('elementor/widgets/register', function ($widgets_manager) {
        require_once __DIR__ . '/hero-widget.php';
        $widgets_manager->register(new \RJ_Hero_Widget());
    });
});
