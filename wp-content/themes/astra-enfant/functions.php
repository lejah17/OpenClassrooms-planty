<?php

add_action( 'wp_enqueue_scripts', function() {

    // Charger le style du thème parent Astra, en héritage
    wp_enqueue_style(
        'astra-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Charger le style du thème enfant, surcharge le parent
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        array('astra-parent-style')
    );

    // Charger le CSS du thème enfant, custom
    wp_enqueue_style('theme-style', get_stylesheet_directory_uri() . '/CSS/theme.css');
}
);

// Afficher le menu
function planty_register_menus() {
    register_nav_menus( array(
        'header' => 'Menu principal du header',
    ) ); /// Emplacement du menu
}
add_action( 'init', 'planty_register_menus' );

// Permet de générer la couleur d'arrière-plan des pages
/// $classes : tableau WordPress qui contient les classes par défaut du <body>.
function planty_body_classes( $classes ) {
    if ( is_page(100) ) {
        /// Ajouter la classe CSS page-blanche au <body> sur cette page
        $classes[] = 'page-blanche';
    }

    if ( is_page(42) ) {
        /// Ajouter la classe CSS page-beige au <body> sur cette page
        $classes[] = 'page-beige';
    }

    if ( is_page(45) ) {
        /// Ajouter la classe CSS page-verte au <body> sur cette page
        $classes[] = 'page-verte';
    }

    return $classes;
}
add_filter( 'body_class', 'planty_body_classes' ); 

// Chargement de CF7 uniquement sur la page "Commander" (évite l'application du CSS sur les autres pages)
function rjs_lwp_contactform_css_js() {
    if( is_page(45) ) {
        wp_enqueue_script('contact-form-7');
        wp_enqueue_style('contact-form-7');
    } else {
        wp_dequeue_script('contact-form-7');
        wp_dequeue_style('contact-form-7');
    }
}
add_action( 'wp_enqueue_scripts', 'rjs_lwp_contactform_css_js' );

// Ajout d'un lien "Admin" dans le menu header uniquement pour les utilisateurs connectés
function planty_add_admin_link( $items, $args ) {

    if ( $args->theme_location === 'header' ) {

        // Vérifier si l'utilisateur est connecté
        if ( is_user_logged_in() ) {

            // Ajouter le lien Admin
            $items .= '<li class="menu-item menu-item-admin">
                <a href="' . admin_url() . '">Admin</a>
            </li>';
        }
    }

    return $items;
}
add_filter( 'wp_nav_menu_items', 'planty_add_admin_link', 10, 2 );

