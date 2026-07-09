<?php

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function now() {
    return date('Y-m-d H:i:s');
}

function log_activity($adminId, $action, $details = '') {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO activity_logs (admin_id, action, details, ip_address, created_at) VALUES (?,?,?,?,NOW())");
    $stmt->execute([$adminId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? null]);
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text ?: 'n-a');
}

function split_full_name($full) {
    $full = trim(preg_replace('/\s+/', ' ', $full));
    $parts = explode(' ', $full, 2);
    $nom = $parts[0] ?? $full;
    $prenom = $parts[1] ?? '-';
    return [mb_strtoupper($nom), $prenom];
}

function format_date_fr($date) {
    if (!$date) return '—';
    $mois = ['','janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $mois[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function badge_statut($statut) {
    $map = [
        'confirmed' => ['Confirmé sur ' . APP_CHAIN_NAME, 'bg-emerald-100 text-emerald-700 border-emerald-300'],
        'pending'   => ['En cours de minage', 'bg-amber-100 text-amber-700 border-amber-300'],
        'failed'    => ['Échec', 'bg-red-100 text-red-700 border-red-300'],
    ];
    return $map[$statut] ?? ['Inconnu', 'bg-gray-100 text-gray-700 border-gray-300'];
}

function upload_file($fileField, $destDir, $allowedExt, $prefix = 'file') {
    if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Aucun fichier valide reçu.'];
    }
    $file = $_FILES[$fileField];
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['ok' => false, 'error' => 'Fichier trop volumineux (max 10 Mo).'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        return ['ok' => false, 'error' => 'Type de fichier non autorisé (.' . $ext . ').'];
    }
    if (!is_dir($destDir)) mkdir($destDir, 0775, true);
    $filename = $prefix . '_' . uniqid() . '_' . time() . '.' . $ext;
    $target = $destDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['ok' => false, 'error' => 'Échec du déplacement du fichier.'];
    }
    return ['ok' => true, 'filename' => $filename, 'path' => $target];
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'à l\'instant';
    if ($diff < 3600) return floor($diff/60) . ' min';
    if ($diff < 86400) return floor($diff/3600) . ' h';
    if ($diff < 2592000) return floor($diff/86400) . ' j';
    return date('d/m/Y', strtotime($datetime));
}
