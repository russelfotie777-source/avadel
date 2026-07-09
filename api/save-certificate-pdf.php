<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);
if (empty($_SESSION['student_id']) && empty($_SESSION['admin_id'])) {
    json_response(['ok' => false, 'error' => 'Connexion requise'], 401);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$type = $input['type'] ?? '';
$id = (int)($input['id'] ?? 0);
$pdfBase64 = $input['pdf'] ?? '';

if (!in_array($type, ['diploma', 'attestation']) || !$id || !$pdfBase64) {
    json_response(['ok' => false, 'error' => 'Paramètres invalides'], 422);
}

$data = preg_replace('#^data:application/pdf;base64,#', '', $pdfBase64);
$binary = base64_decode($data);
if ($binary === false) json_response(['ok' => false, 'error' => 'PDF invalide'], 422);

$db = getDB();
$dir = UPLOAD_PATH . '/certificates';
if (!is_dir($dir)) mkdir($dir, 0775, true);
$filename = ($type === 'diploma' ? 'diplome_certifie_' : 'attestation_') . $id . '_' . time() . '.pdf';
file_put_contents($dir . '/' . $filename, $binary);
$relative = 'uploads/certificates/' . $filename;

$table = $type === 'diploma' ? 'certifications' : 'attestations';
$stmt = $db->prepare("UPDATE {$table} SET pdf_path = ? WHERE id = ?");
$stmt->execute([$relative, $id]);

json_response(['ok' => true, 'path' => $relative]);
