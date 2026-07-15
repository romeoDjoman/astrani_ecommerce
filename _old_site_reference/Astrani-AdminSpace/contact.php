<?php
SESSION_START();
include('../connect_data.php'); // Ajustez chemin
// include('../function.php'); // Assurez-vous que cette fonction est nécessaire et à jour
INCLUDE('S_include_acces.php'); // Ajustez chemin & logique
$active_page = 'contact'; // Nom de page plus logique

// --- Récupération des messages (Préparation pour filtres/pagination) ---
$messages = [];
$fetch_error = null;
$items_per_page = 15; // Configurable
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($current_page - 1) * $items_per_page;

// TODO: Ajouter gestion des filtres (par état, recherche par nom/email/objet)
// TODO: Ajouter gestion du tri

try {
    // Compter le total pour pagination
    $sqlCount = "SELECT COUNT(*) FROM contact "; // Ajouter filtres ici si besoin
    $totalItems = $bdd->query($sqlCount)->fetchColumn();
    $totalPages = ceil($totalItems / $items_per_page);

    // Récupérer les messages pour la page actuelle
    // Attention: `etat` n'était pas sélectionné avant, il faut l'ajouter
    $sql = "SELECT id, name, email, subject, message, created_at, etat
            FROM contact
            ORDER BY created_at DESC -- Plus récent en premier
            LIMIT :limit OFFSET :offset";
    $stmt = $bdd->prepare($sql);
    $stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Error fetching contact messages: " . $e->getMessage());
    $fetch_error = "Impossible de charger les messages pour le moment.";
}

// --- Fonctions Helper PHP (Affichage) ---
function formatMessageDate(string $dateTimeString): string {
    try {
        $date = new DateTime($dateTimeString);
        // Comparer avec aujourd'hui/hier
        $now = new DateTime();
        $diff = $now->diff($date);
        if ($diff->days == 0) {
            return 'Aujourd\'hui à ' . $date->format('H:i');
        } elseif ($diff->days == 1 && $date < $now) {
            return 'Hier à ' . $date->format('H:i');
        } else {
            return $date->format('d/m/Y H:i');
        }
    } catch (Exception $e) { return 'Date invalide'; }
}

function getMessageStatusBadge(string $etat = null): string {
     // Assigner une valeur par défaut si null ou vide pour éviter erreur
    $etat = strtolower(trim($etat ?: 'non_traite')); // ex: 'non_traite' comme défaut

    switch ($etat) {
        case 'lu':
            return '<span class="badge bg-success"><i class="fas fa-check me-1"></i> Lu</span>';
        case 'rejeter':
            return '<span class="badge bg-danger"><i class="fas fa-times me-1"></i> Rejeté</span>';
        case 'en_cours': // Ajouter d'autres statuts si pertinent
             return '<span class="badge bg-warning text-dark"><i class="fas fa-spinner fa-spin me-1"></i> En cours</span>';
        case 'non_traite':
        default:
            // Peut-être différencier visuellement nouveau/non lu?
            return '<span class="badge bg-info text-dark"><i class="far fa-envelope me-1"></i> Nouveau</span>'; // Ou 'Non traité'
    }
}

// Fonction pour tronquer le message
function truncateMessage(string $message, int $length = 100): string {
    if (mb_strlen($message) <= $length) {
        return nl2br(htmlspecialchars($message)); // nl2br pour sauts de ligne
    }
    $truncated = mb_substr($message, 0, $length);
    return nl2br(htmlspecialchars($truncated)) . '... <a href="#" class="read-more small" title="Lire la suite">[+]</a>'; // Lien géré par JS
}


/**
 * Affiche un message flash stocké en session (s'il existe)
 * et le supprime ensuite pour qu'il n'apparaisse qu'une fois.
 * Utilise les classes d'alerte Bootstrap 5.
 */
function display_flash_messages() {
    // Vérifier si la session est active (elle devrait l'être si appelée après SESSION_START())
    if (session_status() !== PHP_SESSION_ACTIVE) {
        // Logguer une erreur ou retourner silencieusement ? Préférable de retourner.
        error_log("Tentative d'affichage de message flash sans session active.");
        return;
    }

    // Vérifier si un message flash existe dans la session
    if (isset($_SESSION['flash_message'])) {
        // Récupérer les données du message
        $message_data = $_SESSION['flash_message'];

        // Supprimer immédiatement le message de la session pour éviter réaffichage
        unset($_SESSION['flash_message']);

        // Valider le type pour sécurité (éviter injection de classes CSS arbitraires)
        $allowed_types = ['success', 'danger', 'warning', 'info', 'primary', 'secondary', 'light', 'dark'];
        $message_type = (isset($message_data['type']) && in_array($message_data['type'], $allowed_types))
                        ? $message_data['type']
                        : 'info'; // Type par défaut si invalide ou manquant

        $message_text = $message_data['message'] ?? 'Notification.'; // Message par défaut

        // Générer le HTML de l'alerte Bootstrap 5 (dismissible)
        // L'ID est optionnel mais peut être utile pour le cibler avec JS si besoin
        echo '<div id="flashMessageAlert" class="alert alert-' . htmlspecialchars($message_type) . ' alert-dismissible fade show m-3" role="alert">';
        echo htmlspecialchars($message_text);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';

        // Optionnel : Ajouter un peu de JS pour faire disparaître l'alerte après X secondes
        echo '<script>
            setTimeout(function() {
                const alertNode = document.getElementById("flashMessageAlert");
                if (alertNode) {
                    const alertInstance = bootstrap.Alert.getOrCreateInstance(alertNode);
                    if (alertInstance) {
                        alertInstance.close();
                    }
                }
            }, 7000); // Disparaît après 7 secondes
        </script>';

    } // Fin if (isset($_SESSION['flash_message']))
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boîte de Réception - Admin</title>

    <!-- ** CSS NETTOYÉ ** -->
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Vos CSS Core (à vérifier si style.css/admin.css sont toujours pertinents avec BS5) -->
    <link href="css/style.css" rel="stylesheet"> <!-- Garder si contient styles de base NiceAdmin utiles -->
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <!-- Garder si gère le responsive du thème -->

    <style>
        .container-main { margin-top: 1rem; padding: 1.5rem; background-color: #fff; border-radius: 0.5rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075);}
        .table th, .table td { vertical-align: middle; font-size: 0.9em; }
        .message-row { cursor: pointer; } /* Indiquer qu'on peut cliquer pour détails */
        .message-row.status-lu { /* Style pour messages lus */
            /* background-color: #f8f9fa; */
            /* font-weight: normal; */
            opacity: 0.8;
        }
         .message-row.status-rejeter {
             text-decoration: line-through;
             opacity: 0.6;
         }
        .message-preview { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .action-btn { margin-left: 3px; padding: 0.2rem 0.4rem; font-size: 0.8em; }
        .message-sender { font-weight: 500; }
         /* Style pour le contenu complet du message dans le modal */
         #messageDetailContent { white-space: pre-wrap; /* Conserver les sauts de ligne */ word-break: break-word; }
    </style>
</head>
<body>
<section id="container" class="">
    <!-- Header -->
    <?PHP INCLUDE('S_include_header_admin.php') ?>
    <!-- Sidebar -->
    <?php INCLUDE('menu.php'); ?>

    <!-- Contenu Principal -->
    <section id="main-content">
        <section class="wrapper">
            <!-- Titre et Fil d'Ariane -->
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header"><i class="fas fa-inbox"></i> Boîte de Réception</h3>
                    <ol class="breadcrumb">
                        <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                        <li class="active">Messages Contact</li>
                    </ol>
                </div>
            </div>

             <!-- Zone Contenu -->
            <div class="container-main">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0">Messages Reçus du Site Public</h2>
                    <!-- Ajouter filtres ici si besoin -->
                    <div>
                        <button class="btn btn-sm btn-outline-secondary" id="refreshMessagesBtn" title="Rafraîchir">
                             <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <?php if ($fetch_error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($fetch_error); ?></div>
                <?php endif; ?>

                <!-- Tableau des Messages -->
                <div class="table-responsive">
                    <table class="table table-hover" id="messagesTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">Statut</th>
                                <th style="width: 20%;">Expéditeur</th>
                                <th style="width: 25%;">Objet</th>
                                <th style="width: 30%;">Aperçu Message</th>
                                <th style="width: 15%;">Date Réception</th>
                                <th style="width: 5%;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="messagesTableBody">
                            <?php if (empty($messages) && !$fetch_error): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5"><i>Aucun message dans la boîte de réception.</i></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($messages as $msg):
                                    $rowClass = 'message-row status-' . strtolower(trim($msg['etat'] ?: 'non_traite'));
                                ?>
                                    <tr id="msg-row-<?php echo $msg['id']; ?>" class="<?php echo $rowClass; ?>" data-message-id="<?php echo $msg['id']; ?>">
                                        <td class="status-cell"><?php echo getMessageStatusBadge($msg['etat']); ?></td>
                                        <td class="message-sender">
                                            <?php echo htmlspecialchars($msg['name']); ?><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($msg['email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                        <td class="message-preview">
                                            <?php echo htmlspecialchars(substr(str_replace(["\r", "\n"], ' ', $msg['message']), 0, 100)); ?>...
                                        </td>
                                        <td class="date-cell">
                                             <span title="<?php echo (new DateTime($msg['created_at']))->format('d/m/Y H:i:s'); ?>">
                                                <?php echo formatMessageDate($msg['created_at']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end actions-cell">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-secondary action-btn viewMessageBtn" title="Voir le message complet">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success action-btn markAsReadBtn" title="Marquer comme lu" <?php echo ($msg['etat'] == 'lu') ? 'disabled' : ''; ?>>
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger action-btn markAsRejectedBtn" title="Rejeter/Supprimer" <?php echo ($msg['etat'] == 'rejeter') ? 'disabled' : ''; ?>>
                                                     <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Fin Tableau -->

                 <!-- Pagination -->
                 <?php if ($totalPages > 1): ?>
                 <nav aria-label="Page navigation messages" class="mt-4 d-flex justify-content-center">
                    <ul class="pagination pagination-sm">
                        <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $current_page - 1; /* Ajouter autres filtres GET */ ?>" aria-label="Précédent">
                                <span aria-hidden="true">«</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; /* Ajouter autres filtres GET */ ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($current_page >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $current_page + 1; /* Ajouter autres filtres GET */ ?>" aria-label="Suivant">
                                <span aria-hidden="true">»</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
                <!-- Fin Pagination -->


            </div> <!-- Fin Container Main -->
        </section> <!-- Fin Wrapper -->
    </section> <!-- Fin Main Content -->
</section> <!-- Fin Container -->

<!-- Modal Voir Message -->
<div class="modal fade" id="messageDetailModal" tabindex="-1" aria-labelledby="messageDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="messageDetailModalLabel">Détails du Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div id="messageDetailLoading" class="text-center my-5"><span class="spinner-border"></span> Chargement...</div>
         <div id="messageDetailError" class="alert alert-danger d-none"></div>
         <div id="messageDetailContentArea">
             <p><strong>De:</strong> <span id="messageDetailSenderName"></span> <<a href="#" id="messageDetailSenderEmail"></a>></p>
             <p><strong>Téléphone:</strong> <span id="messageDetailSenderPhone"></span></p>
             <p><strong>Date:</strong> <span id="messageDetailDate"></span></p>
             <p><strong>Objet:</strong> <span id="messageDetailSubject" class="fw-bold"></span></p>
             <hr>
             <p><strong>Message:</strong></p>
             <div id="messageDetailContent" class="p-3 bg-light rounded border" style="min-height: 150px;"></div>
             <hr>
             <div class="text-end" id="messageDetailActions">
                 <!-- Les boutons d'action peuvent être ajoutés ici aussi si besoin -->
             </div>
         </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        <!-- Optionnel: Bouton Répondre (ouvrirait client mail?) -->
        <a href="#" id="replyToBtn" class="btn btn-primary"><i class="fas fa-reply me-1"></i> Répondre</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Confirmation Suppression/Rejet -->
<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmActionModalLabel">Confirmer l'Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="confirmActionMessageId">
        <input type="hidden" id="confirmActionType"> <!-- 'reject' ou 'delete' -->
        <p id="confirmActionText">Êtes-vous sûr de vouloir effectuer cette action ?</p>
        <div id="confirmActionError" class="alert alert-danger d-none mt-3 p-2"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-danger" id="confirmActionButton">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            Confirmer
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100"></div>

<!-- ** JS NETTOYÉ ** -->
<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Inclure jQuery ici, avant les autres scripts -->
<script src="js/jquery.js"></script>

<!-- Votre script JS pour cette page -->
<script src="js/gestion_messages.js"></script>

<!-- Script pour les messages flash -->
<?php display_flash_messages(); ?>

<!-- Scripts restants -->
<script src="js/scripts.js"></script>
<script src="js/jquery-ui-1.10.4.min.js"></script>
<script src="js/jquery-ui-1.9.2.custom.min.js"></script>
<script src="js/jquery.scrollTo.min.js"></script>
<script src="js/jquery.nicescroll.js" type="text/javascript"></script>
</body>
</html>