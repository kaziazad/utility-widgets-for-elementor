<?php
/**
 * Plugin Name: Utility Widget for Elementor
 * Description: Simple Utility Widgets for Elementor
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

function ecw_register_widgets($widgets_manager) {
    require_once(__DIR__ . '/widgets/calculator-widget.php');
    $widgets_manager->register(new \ECW_Calculator_Widget());
}

add_action('elementor/widgets/register', 'ecw_register_widgets');