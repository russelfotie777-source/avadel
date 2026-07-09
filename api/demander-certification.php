<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$diplomaId = (int)($input['diploma_id'] ?? 0);
$diploma = api_require_student_or_admin_for_diploma($diplomaId);

if (empty($diploma['diplome_original_path'])) {
    json_response(['ok' => false, 'error' => 'Veuillez d\'abord déposer le PDF du diplôme.'], 422);
}

$db = getDB();
$check = $db->prepare("SELECT id, blockchain_status FROM certifications WHERE diploma_id = ?");
$check->execute([$diploma['id']]);
$existing = $check->fetch();
if ($existing) {
    json_response(['ok' => false, 'error' => 'Ce diplôme a déjà une certification en cours ou confirmée.'], 409);
}

$chain = new BlockchainSimulator($db);
$payload = [
    'student_id' => $diploma['student_id'],
    'institution' => $diploma['institution'],
    'filiere' => $diploma['filiere'],
    'niveau' => $diploma['niveau'],
    'date_delivrance' => $diploma['date_delivrance'],
];
$submission = $chain->submit((int)$diploma['id'], $payload, $diploma['diplome_original_path']);

if (!empty($_SESSION['admin_id'])) {
    log_activity($_SESSION['admin_id'], 'submit_certification', 'Soumission certification diplôme #' . $diploma['id']);
}

json_response([
    'ok' => true,
    'certification_id' => $submission['certification_id'],
    'hash' => $submission['hash'],
    'verify_url' => APP_URL . '/public/verify.php?code=' . $submission['hash'],
    'qr_filename' => $submission['qr_filename'],
]);
