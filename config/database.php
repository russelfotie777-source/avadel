<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'diploma_certification');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;max-width:640px;margin:60px auto;background:#fff3f3;border:1px solid #f5c2c2;border-radius:12px;color:#7a1f1f">
                <h2>⚠️ Connexion à la base de données impossible</h2>
                <p>Vérifiez que MySQL/MariaDB est démarré et que la base <b>' . DB_NAME . '</b> a bien été importée
                (fichier <code>sql/avadel.sql</code>) puis que les identifiants dans
                <code>config/database.php</code> sont corrects.</p>
                <p style="color:#999;font-size:13px">Détail technique : ' . htmlspecialchars($e->getMessage()) . '</p>
            </div>');
        }
    }
    return $pdo;
}
