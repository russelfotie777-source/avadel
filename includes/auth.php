<?php

function student_login($matricule, $nom)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM students WHERE matricule = ?");
    $stmt->execute([trim($matricule)]);
    $student = $stmt->fetch();

    if (!$student) return ['ok' => false, 'error' => 'Matricule introuvable. Vérifiez que votre établissement vous a bien pré-inscrit.'];

    if (mb_strtoupper(trim($nom)) !== mb_strtoupper(trim($student['nom']))) {
        return ['ok' => false, 'error' => 'Le nom ne correspond pas au matricule renseigné.'];
    }

    $_SESSION['student_id'] = $student['id'];
    $_SESSION['student_name'] = $student['prenom'] . ' ' . $student['nom'];
    return ['ok' => true, 'student' => $student];
}

function admin_login($username, $password)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([trim($username)]);
    $admin = $stmt->fetch();

    if (!$admin) return ['ok' => false, 'error' => 'Identifiants invalides.'];

    $valid = password_verify($password, $admin['password_hash']) || $password === $admin['password_hash'];
    if (!$valid) return ['ok' => false, 'error' => 'Identifiants invalides.'];

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['username'];
    $_SESSION['admin_role'] = $admin['role'];
    log_activity($admin['id'], 'login', 'Connexion administrateur réussie');
    return ['ok' => true, 'admin' => $admin];
}

function require_student()
{
    if (empty($_SESSION['student_id'])) {
        redirect(APP_URL . '/public/login-etudiant.php');
    }
}

function require_admin()
{
    if (empty($_SESSION['admin_id'])) {
        redirect(APP_URL . '/public/login-admin.php');
    }
}

function current_student()
{
    if (empty($_SESSION['student_id'])) return null;
    static $cache = null;
    if ($cache) return $cache;
    $stmt = getDB()->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    return $cache = $stmt->fetch();
}

function current_admin()
{
    if (empty($_SESSION['admin_id'])) return null;
    static $cache = null;
    if ($cache) return $cache;
    $stmt = getDB()->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $cache = $stmt->fetch();
}

function logout_all()
{
    $_SESSION = [];
    session_destroy();
}
