$(document).ready(function() {
    // --- Voir le message complet ---
    $(document).on('click', '.viewMessageBtn', function() {
        var messageId = $(this).closest('tr').data('message-id');
        // Afficher le modal de chargement
        $('#messageDetailLoading').show();
        $('#messageDetailError').hide();
        $('#messageDetailContentArea').hide();
        $('#messageDetailModal').modal('show');

        // Faire une requête AJAX pour récupérer le contenu du message
        $.ajax({
            url: 'S_ajax_contact.php', // Script AJAX dédié
            type: 'GET',
            data: { action: 'getMessageDetails', messageId: messageId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Remplir le modal avec les données du message
                    $('#messageDetailSenderName').text(response.data.name);
                    $('#messageDetailSenderEmail').attr('href', 'mailto:' + response.data.email).text(response.data.email);
                    $('#messageDetailSenderPhone').text(response.data.phone || 'Non spécifié'); // Gérer le cas où le téléphone est null
                    $('#messageDetailDate').text(response.data.created_at_formatted);
                    $('#messageDetailSubject').text(response.data.subject);
                    $('#messageDetailContent').html(response.data.message); // Utiliser .html() pour interpréter le HTML (sauts de ligne)

                    // Cacher le modal de chargement et afficher le contenu
                    $('#messageDetailLoading').hide();
                    $('#messageDetailContentArea').show();

                    // Optionnel: Activer le bouton "Répondre"
                    $('#replyToBtn').attr('href', 'mailto:' + response.data.email + '?subject=RE: ' + response.data.subject);

                } else {
                    // Afficher une erreur si la requête a échoué
                    $('#messageDetailLoading').hide();
                    $('#messageDetailError').text(response.error).show();
                }
            },
            error: function(xhr, status, error) {
                // Afficher une erreur si la requête AJAX a échoué
                console.error("AJAX error:", status, error);
                $('#messageDetailLoading').hide();
                $('#messageDetailError').text("Erreur lors du chargement du message.").show();
            }
        });
    });

    // --- Marquer comme lu / Rejeter ---
    $(document).on('click', '.markAsReadBtn, .markAsRejectedBtn', function() {
        var messageId = $(this).closest('tr').data('message-id');
        var action = $(this).hasClass('markAsReadBtn') ? 'markAsRead' : 'markAsRejected';
        var confirmText = (action === 'markAsRead') ? "Êtes-vous sûr de vouloir marquer ce message comme lu ?" : "Êtes-vous sûr de vouloir rejeter ce message ?";

        // Préparer et afficher le modal de confirmation
        $('#confirmActionMessageId').val(messageId);
        $('#confirmActionType').val(action);
        $('#confirmActionText').text(confirmText);
        $('#confirmActionError').addClass('d-none').text(''); // Cacher et vider l'erreur
        $('#confirmActionModal').modal('show');
    });

    // --- Confirmation de l'action (Lu/Rejet) ---
    $('#confirmActionButton').on('click', function() {
        var messageId = $('#confirmActionMessageId').val();
        var action = $('#confirmActionType').val();

        // Afficher le spinner sur le bouton
        $(this).prop('disabled', true).find('.spinner-border').removeClass('d-none');
        $('#confirmActionError').addClass('d-none').text(''); // Cacher et vider l'erreur

        $.ajax({
            url: 'S_ajax_contact.php',
            type: 'POST',
            data: { action: action, messageId: messageId },
            dataType: 'json',
            success: function(response) {
                // Masquer le modal de confirmation
                $('#confirmActionModal').modal('hide');

                if (response.success) {
                    // Mettre à jour l'état du message dans le tableau (et désactiver le bouton si 'lu')
                    var row = $('#msg-row-' + messageId);
                    var statusBadge = row.find('.status-cell');

                    if (action === 'markAsRead') {
                        row.removeClass('status-non_traite').addClass('status-lu');
                        statusBadge.html('<span class="badge bg-success"><i class="fas fa-check me-1"></i> Lu</span>');
                        row.find('.markAsReadBtn').prop('disabled', true); // Désactiver le bouton
                    } else if (action === 'markAsRejected') {
                        row.addClass('status-rejeter');
                        statusBadge.html('<span class="badge bg-danger"><i class="fas fa-times me-1"></i> Rejeté</span>');
                        row.hide('slow'); // Option: Cacher la ligne
                    }

                    // Afficher un toast de succès
                    showToast(response.message, 'success');

                } else {
                    // Afficher une erreur dans le modal de confirmation
                    $('#confirmActionError').text(response.error).removeClass('d-none');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
                $('#confirmActionError').text("Erreur lors de la mise à jour du message.").removeClass('d-none');
            },
            complete: function() {
                // Retirer le spinner et réactiver le bouton
                $('#confirmActionButton').prop('disabled', false).find('.spinner-border').addClass('d-none');
            }
        });
    });

    // --- Fonction pour afficher un toast (alerte Bootstrap) ---
    function showToast(message, type = 'info') {
        var toastContainer = $('.toast-container');
        var toastId = 'toast-' + Date.now(); // ID unique pour chaque toast

        var toastMarkup = `
            <div class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true" id="${toastId}">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        toastContainer.append(toastMarkup);

        var toast = new bootstrap.Toast(document.getElementById(toastId));
        toast.show();

        // Optionnel: Supprimer le toast après un délai
        $('#' + toastId).on('hidden.bs.toast', function () {
            $(this).remove();
        });
    }
});