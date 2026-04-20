<?php

add_action( 'wp_enqueue_scripts', function() {

    // Charger le style du thème parent Astra
    wp_enqueue_style(
        'astra-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Charger le style du thème enfant
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        array('astra-parent-style')
    );

    // Charger le CSS du thème enfant
    wp_enqueue_style('theme-style', get_stylesheet_directory_uri() . '/CSS/theme.css');
}
);

// Afficher le menu
function planty_register_menus() {
    register_nav_menus( array(
        'header' => 'Menu principal du header',
    ) );
}
add_action( 'init', 'planty_register_menus' );

// Générer la couleur d'arrière-plan
function planty_body_classes( $classes ) {
    if ( is_page('accueil') ) {
        $classes[] = 'page-blanche';
    }

    if ( is_page('nous-rencontrer') ) {
        $classes[] = 'page-beige';
    }

    if ( is_page('commander') ) {
        $classes[] = 'page-verte';
    }

    return $classes;
}
add_filter( 'body_class', 'planty_body_classes' );
