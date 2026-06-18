<?php

remove_filter( 'style_loader_src', 'chld_thm_cfg_version', 10 );

function astra_child_enqueue_styles() {
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        array( 'astra-theme-css' ),
        filemtime( $theme_dir . '/style.css' )
    );

    wp_enqueue_style(
        'custom-child-css',
        $theme_uri . '/assets/css/style.css',
        array( 'astra-child-style' ),
        filemtime( $theme_dir . '/assets/css/style.css' )
    );

    wp_enqueue_script(
        'custom-menu-js',
        $theme_uri . '/assets/js/menu-toggle.js',
        array(),
        filemtime( $theme_dir . '/assets/js/menu-toggle.js' ),
        true
    );
}

add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles', 999 );
