<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<a class="skip-link screen-reader-text" href="#content">
    <?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
</a>

<div id="page" class="hfeed site">

<?php astra_header_before(); ?>

<header class="site-header">
    <div class="header-container">

        <div class="logo">
            <a href="<?php echo home_url(); ?>"> <!-- renvoi à la page d'accueil -->
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/logo/Logo.png" alt="Logo Planty">
            </a>
        </div>

        <nav class="main-nav"> 
            <?php wp_nav_menu( array( 
                'theme_location' => 'header',
                'container'      => false,
                'menu_class'     => 'menu',
            ) ); ?> <!-- affichage du menu depuis l'emplacement déclaré dans functions.php-->
        </nav>

    </div>
</header>

<?php astra_header_after(); ?> <!-- ajout du contenu après le header-->