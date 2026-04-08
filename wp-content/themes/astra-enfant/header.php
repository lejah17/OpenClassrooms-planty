<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a
	class="skip-link screen-reader-text"
	href="#content">
		<?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
</a>

<div id="page" class="hfeed site">

<!--Header personnalisé ici-->
<header class="site-header">
	<!--Conteneur pour logo + menu-->
    <div class="header-container">
		<!--Conteneur pour le logo seulement-->
        <div class="logo">
			<!--Lien cliquable vers la page d'accueil-->
            <a href="<?php echo home_url(); ?>">
			<img src="http://localhost:10013/wp-content/uploads/2026/04/Logo-3.png" alt="Planty">
			</a>
        </div>

        <nav class="main-nav">
			<!--Fonction permettant d'afficher le menu créé dans le BO-->
            <?php wp_nav_menu( 
				//Tableau de paramètres
				array(
				//Afficher le menu assigné à l'emplacement 'header'
                'theme_location' => 'header',
				//Enlever le conteneur par défaut
                'container'      => false,
				//La balise <ul> dans WordPress prend pour class "menu"
                'menu_class'     => 'menu',
            ) ); ?>
        </nav>

    </div>
</header>

	
	<div id="content" class="site-content">
		<div class="ast-container">
