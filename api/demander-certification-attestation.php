<?php
require_once __DIR__ . '/_bootstrap.php';
if (empty($_SESSION['admin_id'])) json_response(['ok' => false, 'error' => 'Connexion administrateur requise'], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$attestationId = (int)($input['attestation_id'] ?? 0);

$db = getDB();
$stmt = $db->prepare("SELECT a.*, s.nom, s.prenom FROM attestations a JOIN students s ON s.id = a.student_id WHERE a.id = ?");
$stmt->execute([$attestationId]);
$att = $stmt->fetch();
if (!$att) json_response(['ok' => false, 'error' => 'Attestation introuvable'], 404);
if (!empty($att['hash'])) json_response(['ok' => false, 'error' => 'Cette attestation est déjà certifiée.'], 409);

$chain = new BlockchainSimulator($db);
$payload = [
    'student_id' => $att['student_id'],
    'intitule' => $att['intitule_certification'],
    'date_obtention' => $att['date_obtention'],
];
$res = $chain->submitAttestation($attestationId, $payload);

json_response([
    'ok' => true,
    'hash' => $res['hash'],
    'verify_url' => APP_URL . '/public/verify.php?code=' . $res['hash'],
]);
