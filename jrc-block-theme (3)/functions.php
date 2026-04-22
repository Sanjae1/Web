<?php
/**
 * JRC Block Theme Functions
 *
 * @package JRC_Block_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register block patterns
 */
function jrc_block_theme_register_patterns()
{
    register_block_pattern_category(
        'jrc-sections',
        array('label' => __('JRC Sections', 'jrc-block-theme'))
    );
}
add_action('init', 'jrc_block_theme_register_patterns');

/**
 * Enqueue Google Fonts
 */
function jrc_block_theme_fonts()
{
    wp_enqueue_style(
        'jrc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'jrc_block_theme_fonts');
add_action('admin_enqueue_scripts', 'jrc_block_theme_fonts');

/**
 * Add custom block styles
 */
function jrc_block_theme_register_block_styles()
{
    // Card style for groups
    register_block_style(
        'core/group',
        array(
            'name' => 'card',
            'label' => __('Card', 'jrc-block-theme'),
        )
    );

    // Service card style
    register_block_style(
        'core/group',
        array(
            'name' => 'service-card',
            'label' => __('Service Card', 'jrc-block-theme'),
        )
    );

    // Team card style
    register_block_style(
        'core/group',
        array(
            'name' => 'team-card',
            'label' => __('Team Card', 'jrc-block-theme'),
        )
    );

    // News card style
    register_block_style(
        'core/group',
        array(
            'name' => 'news-card',
            'label' => __('News Card', 'jrc-block-theme'),
        )
    );

    // Hero section style
    register_block_style(
        'core/group',
        array(
            'name' => 'hero',
            'label' => __('Hero Section', 'jrc-block-theme'),
        )
    );

    // Top bar style
    register_block_style(
        'core/group',
        array(
            'name' => 'top-bar',
            'label' => __('Top Bar', 'jrc-block-theme'),
        )
    );

    // Footer style
    register_block_style(
        'core/group',
        array(
            'name' => 'footer',
            'label' => __('Footer', 'jrc-block-theme'),
        )
    );

    // JRC social icons style
    register_block_style(
        'core/social-links',
        array(
            'name' => 'jrc-social',
            'label' => __('JRC Social', 'jrc-block-theme'),
        )
    );
}
add_action('init', 'jrc_block_theme_register_block_styles');

/**
 * Customize editor settings
 */
function jrc_block_theme_editor_settings($settings)
{
    // Add custom color names to editor
    $settings['__experimentalFeatures']['color']['palette']['theme'] = array(
        array(
            'name' => __('Sky Blue', 'jrc-block-theme'),
            'slug' => 'primary',
            'color' => '#7DCFEC',
        ),
        array(
            'name' => __('Crimson Red', 'jrc-block-theme'),
            'slug' => 'secondary',
            'color' => '#E31E3C',
        ),
        array(
            'name' => __('Navy Blue', 'jrc-block-theme'),
            'slug' => 'navy',
            'color' => '#002B5B',
        ),
        array(
            'name' => __('Gold', 'jrc-block-theme'),
            'slug' => 'gold',
            'color' => '#FFD700',
        ),
    );

    return $settings;
}
add_filter('block_editor_settings_all', 'jrc_block_theme_editor_settings');

/**
 * Add editor stylesheet for better block editing experience
 */
function jrc_block_theme_add_editor_styles()
{
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'jrc_block_theme_add_editor_styles');
