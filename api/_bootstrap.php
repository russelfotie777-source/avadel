<?php
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

function api_require_student_or_admin_for_diploma(int $diplomaId): array
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM diplomas WHERE id = ?");
    $stmt->execute([$diplomaId]);
    $diploma = $stmt->fetch();
    if (!$diploma) json_response(['ok' => false, 'error' => 'Diplôme introuvable.'], 404);

    $isOwner = !empty($_SESSION['student_id']) && (int)$_SESSION['student_id'] === (int)$diploma['student_id'];
    $isAdmin = !empty($_SESSION['admin_id']);
    if (!$isOwner && !$isAdmin) {
        json_response(['ok' => false, 'error' => 'Accès non autorisé.'], 403);
    }
    return $diploma;
}
