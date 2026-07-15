<?php
session_start();
require_once '../connect_data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['infos'])) {
  // Sanitize and validate input
  $infos = htmlspecialchars(trim($_POST['infos']));

  try {
    // Prepare and execute the SQL query
    $stmt = $bdd->prepare('UPDATE marquee SET infos = :infos');
    $stmt->execute(['infos' => $infos]);

    // Redirect with success message
    $response = 'SUCCESSFUL ADD';
    header("Location: gestion_slide.php?aff_reponse=" . urlencode($response));
    exit;
  } catch (PDOException $e) {
    // Log the error and redirect with an error message
    error_log('Database error: ' . $e->getMessage());
    $response = 'DATABASE ERROR. PLEASE TRY AGAIN LATER.';
    header("Location: gestion_slide.php?aff_reponse_fausse=" . urlencode($response));
    exit;
  }
} else {
  // Redirect with a validation error message
  $response = 'PLEASE FILL OUT ALL FORM FIELDS.';
  header("Location: gestion_slide.php?aff_reponse_fausse=" . urlencode($response));
  exit;
}
?>