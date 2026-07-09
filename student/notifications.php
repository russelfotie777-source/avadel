<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$db->prepare("UPDATE pwa_notifications SET is_read = 1 WHERE user_id = ? AND user_type = 'student'")->execute([$student['id']]);

$stmt = $db->prepare("SELECT * FROM pwa_notifications WHERE user_id = ? AND user_type = 'student' ORDER BY created_at DESC");
$stmt->execute([$student['id']]);
$notifs = $stmt->fetchAll();

$pageTitle = "Notifications";
$active = 'notifications';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/student_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Notifications";
      $userType = 'student'; $userId = $student['id']; $userLabel = $student['prenom'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-3xl mx-auto space-y-3">
      <?php if (empty($notifs)): ?>
        <div class="glass-card lift p-12 text-center" style="background:#fff"><p class="text-muted">Aucune notification.</p></div>
      <?php else: foreach ($notifs as $n): ?>
        <div class="glass-card lift p-5 flex items-start gap-4" style="background:#fff">
          <div class="w-10 h-10 rounded-full bg-gold-100 text-gold-700 flex items-center justify-center shrink-0">🔔</div>
          <div>
            <p class="font-medium text-ink-900"><?= e($n['title']) ?></p>
            <p class="text-sm text-muted mt-1"><?= e($n['message']) ?></p>
            <p class="text-xs text-muted/70 mt-2"><?= time_ago($n['created_at']) ?></p>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
