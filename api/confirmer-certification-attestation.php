<?php
require_once __DIR__ . '/_bootstrap.php';
if (empty($_SESSION['admin_id'])) json_response(['ok' => false, 'error' => 'Connexion administrateur requise'], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$attestationId = (int)($input['attestation_id'] ?? 0);

$db = getDB();
$stmt = $db->prepare("SELECT * FROM attestations WHERE id = ?");
$stmt->execute([$attestationId]);
$att = $stmt->fetch();
if (!$att) json_response(['ok' => false, 'error' => 'Attestation introuvable'], 404);

$chain = new BlockchainSimulator($db);
$chain->confirmAttestation($attestationId);

$notif = $db->prepare("INSERT INTO pwa_notifications (user_id, user_type, title, message, created_at) VALUES (?,?,?,?,NOW())");
$notif->execute([$att['student_id'], 'student', 'Nouvelle attestation reçue ✨', 'Une attestation personnalisée par IA vous a été délivrée : ' . $att['intitule_certification']]);

log_activity($_SESSION['admin_id'], 'attestation_certify', "Certification confirmée pour l'attestation #$attestationId");

$fresh = $db->prepare("SELECT block_number, blockchain_status FROM attestations WHERE id = ?");
$fresh->execute([$attestationId]);
$updated = $fresh->fetch();

json_response(['ok' => true, 'block_number' => $updated['block_number'], 'status' => $updated['blockchain_status']]);
