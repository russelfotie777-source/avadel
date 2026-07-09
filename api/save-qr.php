<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);
$input = json_decode(file_get_contents('php://input'), true) ?? [];

$type = $input['type'] ?? '';
$id = (int)($input['id'] ?? 0);
$image = $input['image'] ?? '';

if (!in_array($type, ['diploma', 'attestation']) || !$id || !$image) {
    json_response(['ok' => false, 'error' => 'Paramètres invalides'], 422);
}
if (empty($_SESSION['student_id']) && empty($_SESSION['admin_id'])) {
    json_response(['ok' => false, 'error' => 'Connexion requise'], 401);
}

$db = getDB();
$table = $type === 'diploma' ? 'certifications' : 'attestations';
$idColumn = $type === 'diploma' ? 'id' : 'id';
$stmt = $db->prepare("SELECT qr_code_path FROM {$table} WHERE {$idColumn} = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row || empty($row['qr_code_path'])) json_response(['ok' => false, 'error' => 'Enregistrement introuvable'], 404);

$data = preg_replace('#^data:image/\w+;base64,#', '', $image);
$binary = base64_decode($data);
if ($binary === false) json_response(['ok' => false, 'error' => 'Image invalide'], 422);

$targetPath = ROOT_PATH . '/' . $row['qr_code_path'];
$dir = dirname($targetPath);
if (!is_dir($dir)) mkdir($dir, 0775, true);
file_put_contents($targetPath, $binary);

json_response(['ok' => true]);
