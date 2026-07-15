<?php
// filepath: c:\wamp64\www\AstraniVente\Astrani-AdminSpace\S_article_banner.php
require_once('../connect_data.php');
$db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

header('Content-Type: application/json');

$article_id = isset($_POST['article_id']) ? intval($_POST['article_id']) : 0;
$banner_text = trim($_POST['banner_text'] ?? '');
$banner_type = $_POST['banner_type'] ?? 'info';

if ($article_id <= 0 || $banner_text === '') {
    echo json_encode(['success' => false, 'message' => 'Champs manquants.']);
    exit;
}

// Vérifier si une bannière existe déjà
$stmt = $db->prepare("SELECT id FROM article_banners WHERE article_id = ?");
$stmt->execute([$article_id]);
if ($stmt->fetch()) {
    // Update
    $stmt = $db->prepare("UPDATE article_banners SET banner_text=?, banner_type=?, updated_at=NOW() WHERE article_id=?");
    $ok = $stmt->execute([$banner_text, $banner_type, $article_id]);
} else {
    // Insert
    $stmt = $db->prepare("INSERT INTO article_banners (article_id, banner_text, banner_type) VALUES (?, ?, ?)");
    $ok = $stmt->execute([$article_id, $banner_text, $banner_type]);
}

echo json_encode(['success' => $ok]);