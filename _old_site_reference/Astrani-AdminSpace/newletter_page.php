<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$active_page = 'gestion_newsletter';

// --- Récupération des abonnés ---
$subscribers = []; $error_db = '';
if ($db_connection) {
    try {
        // Récupérer tous pour gestion (on pourrait ajouter pagination pour bcp d'abonnés)
        $stmt = $db_connection->query("SELECT id, email, first_name, last_name, is_active, subscribed_at FROM newsletter_subscribers ORDER BY subscribed_at DESC");
        $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { /* ... gestion erreur ... */ }
} else { /* ... gestion erreur connexion ... */ }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion Newsletter</title>
    <!-- CSS (Bootstrap 3, Font Awesome, NiceAdmin, Styles perso) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
     <!-- Styles spécifiques -->
    <style>
        .action-buttons { margin-bottom: 20px; }
        .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; }
        /* Style pour TinyMCE (si utilisé) */
        .tox-tinymce { border: 1px solid #ccc; }
    </style>
     <!-- Inclure TinyMCE (ou autre éditeur riche) -->
     <script src="https://cdn.tiny.cloud/1/lb79izg929el4u2guj2zctam81l7rbjj69wkooh9v6171lrb/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
     <script>
         // Configuration de base TinyMCE
         tinymce.init({
             selector: 'textarea.rich-text-editor', // Cible les textarea avec cette classe
             plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
             menubar: 'file edit view insert format tools table help',
             toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
             height: 400,
             // Autres options...
             // Voir la documentation TinyMCE pour la personnalisation
         });
     </script>
</head>
<body>
    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-envelope-o"></i> Gestion Newsletter</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Newsletter</li>
                        </ol>
                    </div>
                </div>

                <!-- Boutons Action -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#sendNewsletterModal">
                            <i class="fa fa-paper-plane"></i> Envoyer une Newsletter
                        </button>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#subscriberModal" id="addSubscriberBtn">
                            <i class="fa fa-plus"></i> Ajouter un Abonné Manuellement
                        </button>
                    </div>
                </div>

                <!-- Affichage Messages Session -->
                <?php // --- Code PHP pour afficher les messages $_SESSION --- ?>
                <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>
                <?php // --- Fin Affichage Messages --- ?>


                <!-- Tableau des Abonnés -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Liste des Abonnés</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Email</th>
                                                <th>Prénom</th>
                                                <th>Nom</th>
                                                <th>Inscrit le</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php if (!empty($subscribers)): ?>
                                                <?php foreach ($subscribers as $sub): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($sub['email']); ?></td>
                                                        <td><?php echo htmlspecialchars($sub['first_name'] ?? '-'); ?></td>
                                                        <td><?php echo htmlspecialchars($sub['last_name'] ?? '-'); ?></td>
                                                        <td><?php echo date('d/m/Y H:i', strtotime($sub['subscribed_at'])); ?></td>
                                                        <td>
                                                            <span class="label <?php echo $sub['is_active'] ? 'label-success' : 'label-danger'; ?>">
                                                                <?php echo $sub['is_active'] ? 'Actif' : 'Inactif'; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-info btn-xs send-personal-btn"
                                                                    data-email="<?php echo htmlspecialchars($sub['email']); ?>"
                                                                    title="Envoyer email personnalisé" data-toggle="tooltip">
                                                                <i class="fa fa-envelope"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-primary btn-xs edit-subscriber-btn"
                                                                    data-id="<?php echo $sub['id']; ?>"
                                                                    data-email="<?php echo htmlspecialchars($sub['email']); ?>"
                                                                    data-fname="<?php echo htmlspecialchars($sub['first_name'] ?? ''); ?>"
                                                                    data-lname="<?php echo htmlspecialchars($sub['last_name'] ?? ''); ?>"
                                                                    data-active="<?php echo $sub['is_active']; ?>"
                                                                    title="Modifier" data-toggle="tooltip">
                                                                <i class="fa fa-pencil"></i>
                                                            </button>
                                                             <button type="button" class="btn btn-danger btn-xs delete-subscriber-btn"
                                                                    data-id="<?php echo $sub['id']; ?>"
                                                                    data-email="<?php echo htmlspecialchars($sub['email']); ?>"
                                                                    title="Désactiver" data-toggle="tooltip">
                                                                <i class="fa fa-trash-o"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                 <?php endforeach; ?>
                                             <?php else: ?>
                                                 <tr><td colspan="6" class="text-center">Aucun abonné trouvé.</td></tr>
                                             <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            </section> <!-- /.wrapper -->
        </section> <!-- /#main-content -->

        <!-- MODALES -->

        <!-- Modale Envoyer Newsletter (Mass Email) -->
        <div class="modal fade" id="sendNewsletterModal" tabindex="-1" role="dialog" aria-labelledby="sendNewsletterModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form id="sendNewsletterForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="sendNewsletterModalLabel">Composer et Envoyer une Newsletter</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="newsletter_subject">Sujet *</label>
                                <input type="text" class="form-control" id="newsletter_subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="newsletter_body">Contenu de l'e-mail *</label>
                                <textarea class="form-control rich-text-editor" id="newsletter_body" name="body" rows="15"></textarea>
                                <small>Utilisez les placeholders : `{firstName}`, `{lastName}`, `{email}` pour personnaliser (si disponible).</small>
                            </div>
                             <hr>
                             <div class="form-group">
                                 <label for="test_email_recipient">Envoyer un test à :</label>
                                 <div class="input-group">
                                     <input type="email" class="form-control" id="test_email_recipient" placeholder="Adresse e-mail de test">
                                     <span class="input-group-btn">
                                         <button class="btn btn-default" type="button" id="sendTestEmailBtn">Envoyer Test</button>
                                     </span>
                                 </div>
                                 <div id="testEmailFeedback" class="mt-2 small" style="display:none;"></div>
                             </div>
                        </div>
                        <div class="modal-footer">
                            <div id="massSendFeedback" class="pull-left text-danger" style="display:none;"></div>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-success" id="sendMassEmailBtn">
                                <i class="fa fa-paper-plane"></i> Envoyer à tous les Abonnés Actifs
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


       <!-- Modale Ajouter/Modifier Abonné -->
       <div class="modal fade" id="subscriberModal" tabindex="-1" role="dialog" aria-labelledby="subscriberModalLabel">
           <div class="modal-dialog" role="document">
               <div class="modal-content">
                   <form id="subscriberForm">
                       <div class="modal-header">
                           <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                           <h4 class="modal-title" id="subscriberModalLabel">Ajouter un Abonné</h4>
                       </div>
                       <div class="modal-body">
                           <input type="hidden" name="subscriber_id" id="subscriber_id">
                           <div class="form-group">
                               <label for="sub_email">Email *</label>
                               <input type="email" class="form-control" id="sub_email" name="email" required>
                           </div>
                           <div class="form-group">
                               <label for="sub_fname">Prénom</label>
                               <input type="text" class="form-control" id="sub_fname" name="first_name">
                           </div>
                           <div class="form-group">
                               <label for="sub_lname">Nom</label>
                               <input type="text" class="form-control" id="sub_lname" name="last_name">
                           </div>
                           <div class="form-group">
                                <label for="sub_active">État</label>
                                <select name="is_active" id="sub_active" class="form-control">
                                    <option value="1">Actif</option>
                                    <option value="0">Inactif</option>
                                </select>
                            </div>
                            <div id="subscriberFormFeedback" class="mt-2 small text-danger" style="display:none;"></div>
                       </div>
                       <div class="modal-footer">
                           <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                           <button type="submit" class="btn btn-primary">Enregistrer</button>
                       </div>
                   </form>
               </div>
           </div>
       </div>

        <!-- Modale Envoyer Email Personnalisé (Optionnel) -->
        <div class="modal fade" id="sendPersonalModal" tabindex="-1" role="dialog" aria-labelledby="sendPersonalModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form id="sendPersonalForm">
                        <div class="modal-header">
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                             <h4 class="modal-title" id="sendPersonalModalLabel">Envoyer un E-mail Personnalisé</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="recipient_email" id="personal_recipient_email">
                             <div class="form-group">
                                 <label>Destinataire</label>
                                 <p class="form-control-static" id="personal_recipient_display"></p>
                             </div>
                             <div class="form-group">
                                 <label for="personal_subject">Sujet *</label>
                                 <input type="text" class="form-control" id="personal_subject" name="subject" required>
                             </div>
                             <div class="form-group">
                                 <label for="personal_body">Contenu *</label>
                                 <!-- Utiliser un ID différent pour le textarea si TinyMCE doit être distinct -->
                                 <textarea class="form-control rich-text-editor" id="personal_body" name="body" rows="10"></textarea>
                             </div>
                             <div id="personalSendFeedback" class="mt-2 small text-danger" style="display:none;"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-info">Envoyer l'E-mail</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </section> <!-- /#container -->

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>

    <!-- Script personnalisé pour la page Newsletter -->
    <script>
      $(document).ready(function() {
          $('[data-toggle="tooltip"]').tooltip();

          // --- Gestion Modale Ajouter/Modifier Abonné ---
          function resetSubscriberModal() {
              $('#subscriberModalLabel').text('Ajouter un Abonné');
              $('#subscriberForm')[0].reset();
              $('#subscriber_id').val('');
              $('#sub_active').val('1');
              $('#subscriberFormFeedback').hide();
          }

          $('#addSubscriberModal').on('show.bs.modal', resetSubscriberModal);

          $('.edit-subscriber-btn').on('click', function() {
              resetSubscriberModalForAdd(); // Commence par réinitialiser
              $('#subscriberModalLabel').text('Modifier l\'Abonné'); // Change le titre

              // Pré-remplir les champs avec les données du bouton
              $('#subscriber_id').val($(this).data('id'));
              $('#sub_email').val($(this).data('email'));
                // Optionnel: rendre l'email non modifiable
                // $('#sub_email').prop('readonly', true);
              $('#sub_fname').val($(this).data('fname'));
              $('#sub_lname').val($(this).data('lname'));
              $('#sub_active').val($(this).data('active')); // Sélectionne la bonne option (0 ou 1)

              // Ouvrir la modale (si le data-toggle/target ne suffit pas, bien qu'il devrait)
              $('#subscriberModal').modal('show'); // Décommentez si nécessaire
          });

          // Optionnel: Réinitialiser quand la modale est fermée, peu importe comment
          $('#subscriberModal').on('hidden.bs.modal', function () {
                // Vous pouvez choisir de toujours réinitialiser ou non
                // resetSubscriberModalForAdd();
           });

          // Fonction pour réinitialiser la modale en mode "Ajout"
          function resetSubscriberModalForAdd() {
              $('#subscriberModalLabel').text('Ajouter un Abonné');
              $('#subscriberForm')[0].reset(); // Réinitialise les valeurs du formulaire
              $('#subscriber_id').val('');     // Vide l'ID caché
              $('#sub_active').val('1');       // Remet l'état à 'Actif' par défaut
              $('#subscriberFormFeedback').hide().text(''); // Cache les anciens messages d'erreur
              // Assurer que l'email est éditable (au cas où il serait désactivé en mode édition)
              $('#sub_email').prop('readonly', false);
          }

        // QUAND LE BOUTON "AJOUTER" EST CLIQUÉ : Préparer la modale AVANT qu'elle ne s'ouvre
        $('#addSubscriberBtn').on('click', function() {
            resetSubscriberModalForAdd();
            // Le data-toggle="modal" et data-target="#subscriberModal" s'occuperont de l'ouvrir ensuite
        });

          // AJAX pour sauvegarder l'abonné (ajout/modif)
          $('#subscriberForm').on('submit', function(e) {
              e.preventDefault();
              var $form = $(this);
              var $feedback = $('#subscriberFormFeedback');
              var $button = $form.find('button[type="submit"]');
              $feedback.hide();
              $button.prop('disabled', true);

              $.ajax({
                  url: 'S_save_subscriber.php', // ** CRÉER CE SCRIPT **
                  type: 'POST', data: $form.serialize(), dataType: 'json',
                  success: function(response) {
                      if (response.success) {
                          $('#subscriberModal').modal('hide');
                          // Recharger la page pour voir les changements (simple)
                          // Ou mieux: mettre à jour la ligne du tableau dynamiquement avec JS
                          location.reload();
                      } else { $feedback.text(response.message || 'Erreur').show(); }
                  },
                  error: function() { $feedback.text('Erreur serveur.').show(); },
                  complete: function() { $button.prop('disabled', false); }
              });
          });

          // --- Désactivation (Suppression logique) ---
          $('.delete-subscriber-btn').on('click', function() {
              var subId = $(this).data('id');
              var subEmail = $(this).data('email');
              if (confirm("Êtes-vous sûr de vouloir désactiver l'abonné '" + subEmail + "' ?\nIl ne recevra plus d'e-mails.")) {
                  $.ajax({
                      url: 'S_delete_subscriber.php', // ** CRÉER CE SCRIPT (qui fait un UPDATE is_active=0) **
                      type: 'POST', data: { id: subId }, dataType: 'json',
                      success: function(response) {
                          if (response.success) { location.reload(); }
                          else { alert('Erreur: ' + (response.message || 'Impossible de désactiver.')); }
                      },
                      error: function() { alert('Erreur serveur.'); }
                  });
              }
          });

          // --- Gestion Modale Envoi Newsletter ---

          // Envoi Test Email
          $('#sendTestEmailBtn').on('click', function() {
              var $button = $(this);
              var $feedback = $('#testEmailFeedback');
              var recipient = $('#test_email_recipient').val();
              var subject = $('#newsletter_subject').val();
              var body = tinymce.get('newsletter_body').getContent(); // Récupérer contenu TinyMCE

              if (!recipient || !subject || !body) {
                  alert('Veuillez saisir un destinataire, un sujet et un contenu pour le test.'); return;
              }
              $feedback.hide(); $button.prop('disabled', true).text('Envoi...');

              $.ajax({
                  url: 'S_send_test_email.php', // ** CRÉER CE SCRIPT **
                  type: 'POST', data: { recipient: recipient, subject: subject, body: body }, dataType: 'json',
                  success: function(response) { $feedback.text(response.message || 'Erreur').addClass(response.success ? 'text-success' : 'text-danger').show(); },
                  error: function() { $feedback.text('Erreur serveur.').addClass('text-danger').show(); },
                  complete: function() { $button.prop('disabled', false).text('Envoyer Test'); }
              });
          });

          // Envoi Mass Email (ATTENTION: NE PAS FAIRE DANS LE NAVIGATEUR POUR DE VRAIES LISTES IMPORTANTES)
          $('#sendNewsletterForm').on('submit', function(e) {
              e.preventDefault();
              var $form = $(this);
              var $feedback = $('#massSendFeedback');
              var $button = $('#sendMassEmailBtn');
              var subject = $('#newsletter_subject').val();
              var body = tinymce.get('newsletter_body').getContent();

              if (!subject || !body) { alert('Sujet et contenu requis.'); return; }

              if (!confirm("Êtes-vous VRAIMENT sûr d'envoyer cette newsletter à TOUS les abonnés actifs ?\nCette action ne peut pas être annulée.")) { return; }

              $feedback.hide(); $button.prop('disabled', true).find('i').removeClass('fa-paper-plane').addClass('fa-spinner fa-spin');

              // ** IMPORTANT : Cette approche AJAX directe est OK pour PETITES listes (< 50-100) **
              // ** Pour de plus grandes listes, il faut un système de file d'attente (queue) en backend **
              // ** L'AJAX déclencherait juste l'ajout à la queue, et un script cron ferait l'envoi réel **
              $.ajax({
                  url: 'S_process_mass_email.php', // ** CRÉER CE SCRIPT (très soigneusement!) **
                  type: 'POST', data: { subject: subject, body: body }, dataType: 'json',
                  success: function(response) {
                      if(response.success) {
                          alert('Envoi de la newsletter démarré/terminé. Nombre d\'emails envoyés: ' + (response.sent_count || 'N/A'));
                          $('#sendNewsletterModal').modal('hide');
                      } else {
                          $feedback.text(response.message || 'Erreur lors de l\'envoi.').show();
                      }
                  },
                  error: function() { $feedback.text('Erreur serveur lors du lancement de l\'envoi.').show(); },
                  complete: function() { $button.prop('disabled', false).find('i').removeClass('fa-spinner fa-spin').addClass('fa-paper-plane'); }
              });
          });

          // --- Gestion Modale Envoi Personnel ---
          $('.send-personal-btn').on('click', function() {
              var email = $(this).data('email');
              $('#personal_recipient_email').val(email);
              $('#personal_recipient_display').text(email);
              $('#sendPersonalForm')[0].reset(); // Reset subject/body
              // Vider le contenu TinyMCE pour le corps perso
              if (tinymce.get('personal_body')) { tinymce.get('personal_body').setContent(''); }
              $('#personalSendFeedback').hide();
              $('#sendPersonalModal').modal('show');
          });

          $('#sendPersonalForm').on('submit', function(e) {
              e.preventDefault();
              var $form = $(this); var $feedback = $('#personalSendFeedback'); var $button = $form.find('button[type="submit"]');
              var body = tinymce.get('personal_body') ? tinymce.get('personal_body').getContent() : $('#personal_body').val(); // Adapter si pas de TinyMCE ici

              if (!body || !$form.find('#personal_subject').val()) { $feedback.text('Sujet et contenu requis.').show(); return; }

              $feedback.hide(); $button.prop('disabled', true);

              $.ajax({
                  url: 'S_send_personal_email.php', // ** CRÉER CE SCRIPT **
                  type: 'POST', data: $form.serialize() + '&body=' + encodeURIComponent(body), dataType: 'json', // Envoyer body séparément si TinyMCE
                  success: function(response) {
                      if(response.success) { alert('Email envoyé avec succès à ' + $('#personal_recipient_email').val()); $('#sendPersonalModal').modal('hide'); }
                      else { $feedback.text(response.message || 'Erreur envoi.').show(); }
                  },
                  error: function() { $feedback.text('Erreur serveur.').show(); },
                  complete: function() { $button.prop('disabled', false); }
              });
          });

      });
    </script>

</body>
</html>