<?php

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'beans-child-style', get_stylesheet_uri() );
});
