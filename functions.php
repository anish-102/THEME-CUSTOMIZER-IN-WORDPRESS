<?php
/**
 * THEME CUSTOMIZER IN WORDPRESS
 * Modern WordPress Theme Customizer with Stunning UI/UX
 * 
 * @package ThemeCustomizerWordPress
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function theme_customizer_setup() {
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'theme-customizer'),
        'footer' => __('Footer Menu', 'theme-customizer'),
    ));
}
add_action('after_setup_theme', 'theme_customizer_setup');

// Enqueue theme styles and scripts
function theme_customizer_scripts() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap', array(), null);
    wp_enqueue_style('theme-style', get_stylesheet_uri(), array('google-fonts'), '1.0.0');
    wp_enqueue_script('theme-script', get_template_directory_uri() . '/js/theme.js', array('jquery'), '1.0.0', true);

    wp_localize_script('theme-script', 'themeAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('theme_customizer_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'theme_customizer_scripts');

// Theme Customizer Configuration
function theme_customizer_register($wp_customize) {

    require_once get_template_directory() . '/inc/customizer-controls.php';

    $wp_customize->remove_section('colors');
    $wp_customize->remove_section('background_image');

    // MAIN PANEL
    $wp_customize->add_panel('theme_customizer_panel', array(
        'title' => __('Theme Customizer', 'theme-customizer'),
        'description' => __('Customize your theme with stunning modern controls', 'theme-customizer'),
        'priority' => 30,
        'capability' => 'edit_theme_options',
    ));

    // SITE IDENTITY SECTION
    $wp_customize->add_section('site_identity_custom', array(
        'title' => __('🏠 Site Identity', 'theme-customizer'),
        'panel' => 'theme_customizer_panel',
        'priority' => 10,
    ));

    // COLORS & GRADIENTS SECTION
    $wp_customize->add_section('colors_gradients', array(
        'title' => __('🎨 Colors & Gradients', 'theme-customizer'),
        'panel' => 'theme_customizer_panel',
        'priority' => 20,
    ));

    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default' => '#667eea',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('Primary Color', 'theme-customizer'),
        'section' => 'colors_gradients',
        'description' => __('Main brand color for buttons and links', 'theme-customizer'),
    )));

    // Additional settings and controls would continue here...
}
add_action('customize_register', 'theme_customizer_register');

// Sanitization functions
function theme_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? true : false);
}

function theme_sanitize_select($input, $setting) {
    $input = sanitize_key($input);
    $choices = $setting->manager->get_control($setting->id)->choices;
    return (array_key_exists($input, $choices) ? $input : $setting->default);
}

// Generate dynamic CSS
function theme_generate_css() {
    $primary_color = get_theme_mod('primary_color', '#667eea');
    $secondary_color = get_theme_mod('secondary_color', '#764ba2');

    $css = ":root {
        --primary-color: {$primary_color};
        --secondary-color: {$secondary_color};
    }

    body {
        font-family: 'Inter', sans-serif;
        color: #1f2937;
        background-color: #ffffff;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }";

    return $css;
}

function theme_output_css() {
    echo '<style type="text/css" id="theme-customizer-css">' . theme_generate_css() . '</style>';
}
add_action('wp_head', 'theme_output_css');

function theme_get_option($option, $default = '') {
    return get_theme_mod($option, $default);
}
