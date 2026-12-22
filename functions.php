
<?php
/**
 * Nexora Theme Setup
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function nexora_theme_setup() {

    add_theme_support( 'wp-block-styles' );

    add_theme_support( 'editor-styles' );

    add_theme_support( 'responsive-embeds' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'title-tag' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    load_theme_textdomain(
        'nexora',
        get_template_directory() . '/languages'
    );
}
add_action( 'after_setup_theme', 'nexora_theme_setup' );
