<footer class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="footer-widget">
                    <h5>Pages Utiles</h5>
                    <ul>
                        <li><a href="shop.php">Produits</a></li>
                        <li><a href="shopping-cart.php">Panier</a></li>
                        <li><a href="my_favorites.php">Coup de coeur</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="footer-left">
                    <div class="footer-widget">
                        <h5>Politique Astrani</h5>
                        <ul>
                            <?PHP 
                                $sql_active_static = "SELECT * FROM static_pages WHERE is_active = 1 ORDER BY sort_order ASC";
                                $stmt_sql_active_static = $db_connection->query($sql_active_static);
                            while ($available_currencies = $stmt_sql_active_static->fetch()) {
                            ?>
                            <li>
                                <a href="static_page.php?page=<?PHP echo$available_currencies['page_key']; ?>">
                                    <?PHP echo$available_currencies['title']; ?>
                                </a>
                            </li>
                            <?PHP } ?>
                        </ul>
                    </div>
                    <div class="footer-social">
                        <?PHP while ($ResIconQuery = $IconQuery->fetch()) { ?>
                            <a href="<?PHP echo$ResIconQuery['link']; ?>">
                                <i class="fab fa-<?PHP echo$ResIconQuery['icon']; ?>"></i>
                            </a>
                        <?PHP } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <!-- <div class="newslatter-item">
                    <h5>Restez Informés de nos offres</h5>
                    <p>Vous recevez des mails sur nos offres de réduction.</p>
                    <form action="S_ajout_newsletter.php" method="post" class="subscribe-form">
                        <input type="email" name="mail" placeholder="Entrer Votre mail">
                        <button type="submit">Subscribe</button>
                    </form>
                </div> -->
                <!-- Footer Newsletter Section -->
                <div class="footer-newsletter">
                    <h5>Restons Connectés</h5>
                    <p>Recevez nos actualités et offres exclusives.</p>
                    <form id="footerNewsletterForm">
                        <div class="input-group">
                            <input type="email" class="form-control" name="email" placeholder="Votre adresse e-mail" required>
                            <span class="input-group-btn">
                                <button class="btn btn-primary" type="submit">S'abonner</button>
                            </span>
                        </div>
                        <div id="footerNewsletterFeedback" class="mt-2 small" style="display: none;"></div>
                    </form>
                </div>

                <!-- Ajouter le JS correspondant -->
                <script>
                    $(document).ready(function() {
                        $('#footerNewsletterForm').on('submit', function(e) {
                            e.preventDefault();
                            var $form = $(this);
                            var $feedbackDiv = $('#footerNewsletterFeedback');
                            var $button = $form.find('button');
                            var originalButtonText = $button.text();

                            $feedbackDiv.hide().removeClass('text-success text-danger');
                            $button.prop('disabled', true).text('...');

                            $.ajax({
                                url: 'S_subscribe_newsletter.php', type: 'POST', data: $form.serialize(), dataType: 'json',
                                success: function(response) {
                                    $feedbackDiv.text(response.message || (response.success ? 'Inscription réussie !' : 'Erreur.')).addClass(response.success ? 'text-success' : 'text-danger').show();
                                    if(response.success) $form.find('input[type="email"]').val(''); // Vider le champ si succès
                                },
                                error: function() { $feedbackDiv.text('Erreur serveur.').addClass('text-danger').show(); },
                                complete: function() { $button.prop('disabled', false).text(originalButtonText); }
                            });
                        });
                    });
                </script>
            </div>
        </div>
    </div>
</footer>