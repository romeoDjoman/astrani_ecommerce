<?php
// filepath: c:\wamp64\www\AstraniVente\Astrani-AdminSpace\S_get_article_banner.php
require_once('../connect_data.php');
$db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

header('Content-Type: application/json');
$article_id = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;
if ($article_id <= 0) { echo json_encode([]); exit; }

$stmt = $db->prepare("SELECT banner_text, banner_type FROM article_banners WHERE article_id = ?");
$stmt->execute([$article_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo json_encode($row ?: []);