<!-- hook structurel du thème parent-->
<?php astra_content_bottom(); ?>
<!-- fermeture des conteneurs pour placer le footer en-dessous -->
        </div> <!-- ast-container, conteneur principal -->
    </div><!-- #content, contenu du site -->

<?php astra_content_after(); ?> <!-- ajout de contenu après les conteneurs-->

<footer id="site-footer" class="site-footer">

    <div class="footer-banner">
        <!-- chargement du style du thème enfant-->
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/elements-graphiques-HD/footer-banner.png" alt="Bannière Planty">
    </div>

    <div class="footer-mentions">
        <!-- renvoi vers la page-->
        <a href="/privacy-policy/">Mentions légales</a>
    </div>

</footer>

    </div><!-- #page -->

<?php
    astra_body_bottom();
    wp_footer();
?>

</body>
</html>
