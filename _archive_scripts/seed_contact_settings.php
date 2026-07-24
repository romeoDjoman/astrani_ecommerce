<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';
$db = 'astranig_bd';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$header_data = json_encode([
    'fr' => [
        'title_start' => 'Contactez',
        'title_italic' => '-nous',
        'subtitle' => 'Nous sommes à votre écoute pour toute question ou demande d\'information.'
    ]
], JSON_UNESCAPED_UNICODE);

$form_data = json_encode([
    'fr' => [
        'title' => 'Envoyez-nous un message',
        'description' => 'Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.',
        'name_label' => 'Nom complet',
        'email_label' => 'Adresse email',
        'subject_label' => 'Sujet',
        'message_label' => 'Message',
        'button_text' => 'Envoyer le message'
    ]
], JSON_UNESCAPED_UNICODE);

$contact_details = json_encode([
    'fr' => [
        'description' => 'Vous pouvez également nous joindre via nos coordonnées directes.',
        'phone_title' => 'Téléphone',
        'phone_number' => '+225 00 00 00 00',
        'email_title' => 'Email',
        'email_address' => 'contact@group-astrani.com',
        'address_title' => 'Adresse',
        'address_text' => "Abidjan, Côte d'Ivoire"
    ]
], JSON_UNESCAPED_UNICODE);

// Check if a record exists
$result = $conn->query("SELECT id FROM contact_settings LIMIT 1");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id = $row['id'];
    $stmt = $conn->prepare("UPDATE contact_settings SET header_data = ?, form_data = ?, contact_details = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("sssi", $header_data, $form_data, $contact_details, $id);
} else {
    $stmt = $conn->prepare("INSERT INTO contact_settings (header_data, form_data, contact_details, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("sss", $header_data, $form_data, $contact_details);
}

if ($stmt->execute()) {
    echo "Contact settings saved successfully.\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
