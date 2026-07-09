<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$certId = (int)($input['certification_id'] ?? 0);

$db = getDB();
$stmt = $db->prepare("SELECT c.*, d.student_id, d.id as diploma_id FROM certifications c JOIN diplomas d ON d.id = c.diploma_id WHERE c.id = ?");
$stmt->execute([$certId]);
$cert = $stmt->fetch();
if (!$cert) json_response(['ok'=>false,'error'=>'Certification introuvable'], 404);

$isOwner = !empty($_SESSION['student_id']) && (int)$_SESSION['student_id'] === (int)$cert['student_id'];
$isAdmin = !empty($_SESSION['admin_id']);
if (!$isOwner && !$isAdmin) json_response(['ok'=>false,'error'=>'Accès non autorisé'], 403);

$chain = new BlockchainSimulator($db);
$chain->confirm($certId);

$upd = $db->prepare("UPDATE diplomas SET statut = 'certifie' WHERE id = ?");
$upd->execute([$cert['diploma_id']]);

$notif = $db->prepare("INSERT INTO pwa_notifications (user_id, user_type, title, message, created_at) VALUES (?,?,?,?,NOW())");
$notif->execute([$cert['student_id'], 'student', 'Diplôme certifié ✅', 'Votre diplôme a été certifié avec succès sur ' . APP_CHAIN_NAME . '.']);

if ($isAdmin) log_activity($_SESSION['admin_id'], 'blockchain_certify', 'Certification confirmée pour diplôme #' . $cert['diploma_id']);

$fresh = $db->prepare("SELECT * FROM certifications WHERE id = ?");
$fresh->execute([$certId]);
$updatedCert = $fresh->fetch();

json_response(['ok' => true, 'block_number' => $updatedCert['block_number'], 'status' => $updatedCert['blockchain_status']]);
