<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);
if (empty($_SESSION['student_id'])) json_response(['ok'=>false,'error'=>'Connexion requise'], 401);

$diplomaId = (int)($_POST['diploma_id'] ?? 0);
$diploma = api_require_student_or_admin_for_diploma($diplomaId);

$upload = upload_file('fichier', UPLOAD_PATH . '/diplomas', ALLOWED_DOC_TYPES, 'diploma_' . $diploma['id']);
if (!$upload['ok']) json_response(['ok' => false, 'error' => $upload['error']], 422);

$db = getDB();
$stmt = $db->prepare("UPDATE diplomas SET diplome_original_path = ?, statut = 'soumis' WHERE id = ?");
$stmt->execute(['uploads/diplomas/' . $upload['filename'], $diploma['id']]);

json_response(['ok' => true, 'message' => 'Diplôme déposé avec succès. Vous pouvez désormais demander sa certification.']);
