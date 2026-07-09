<?php
require_once __DIR__ . '/_bootstrap.php';
if (empty($_SESSION['admin_id'])) json_response(['ok' => false, 'error' => 'Connexion administrateur requise'], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Méthode invalide'], 405);

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$ai = new AIPersonalizer(getDB());

$ctx = [
    'prenom' => trim($input['prenom'] ?? ''),
    'nom' => trim($input['nom'] ?? ''),
    'intitule' => trim($input['intitule'] ?? 'la formation suivie'),
    'institution' => trim($input['institution'] ?? ''),
    'score' => $input['score'] !== '' && isset($input['score']) ? (float)$input['score'] : null,
    'competences' => $input['competences'] ?? '',
];

$description = $ai->generateDescription($ctx);
$mention = $ai->suggestMention($ctx['score']);

json_response(['ok' => true, 'description' => $description, 'mention' => $mention]);
