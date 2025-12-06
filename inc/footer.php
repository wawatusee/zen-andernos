<footer>
    <div class="footerNav">
        <nav class="navfooterbloc">
            <h3>Menu</h3>
            <?php echo $menuMain_view ?>
        </nav>



        <nav class="navfooterbloc">
            <h3>Liens amis</h3>
            <?php
            // Appel du modèle et de la vue pour les liens externes
            $externalLinks_model = $menus->getMenu("external_links");

            require_once("../src/view/view_external_links.php");

            $externalLinksView = new ViewExternalLinks();
            echo $externalLinksView->getViewExternalLinks($externalLinks_model);
            ?>
        </nav>
        <nav class="navfooterbloc">
            <h3>Contacts</h3>
            <a class="maillink" href="mailto:info@zen-andernos.fr">info@zen-andernos.fr</a>
            <a class="phonelink" href="tel:+33670882128">Tel : +33 6 70 88 21 28</a>
        </nav>
    </div>
</footer>