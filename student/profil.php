<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $stmt = $db->prepare("UPDATE students SET email = ?, telephone = ? WHERE id = ?");
    $stmt->execute([$email ?: null, $tel ?: null, $student['id']]);
    $success = "Profil mis à jour avec succès.";
    $student['email'] = $email; $student['telephone'] = $tel;
}

$pageTitle = "Mon profil";
$active = 'profil';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/student_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Mon profil";
      $userType = 'student'; $userId = $student['id']; $userLabel = $student['prenom'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-2xl mx-auto">
      <div class="glass-card lift p-8" style="background:#fff">
        <div class="flex items-center gap-4 mb-8">
          <div class="w-16 h-16 rounded-full bg-ink-900 text-gold-300 flex items-center justify-center font-display text-2xl">
            <?= e(mb_strtoupper(mb_substr($student['prenom'],0,1))) ?>
          </div>
          <div>
            <p class="font-display text-xl text-ink-900"><?= e($student['prenom'] . ' ' . $student['nom']) ?></p>
            <p class="text-sm text-muted font-mono">Matricule <?= e($student['matricule']) ?></p>
          </div>
        </div>

        <?php if ($success): ?><div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5"><?= e($success) ?></div><?php endif; ?>

        <form method="post" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Nom</label>
              <input disabled value="<?= e($student['nom']) ?>" class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/10 bg-paper-dim text-muted"></div>
            <div><label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Prénom</label>
              <input disabled value="<?= e($student['prenom']) ?>" class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/10 bg-paper-dim text-muted"></div>
          </div>
          <div>
            <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Adresse e-mail</label>
            <input type="email" name="email" value="<?= e($student['email']) ?>" placeholder="vous@email.com"
              class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
          </div>
          <div>
            <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Téléphone</label>
            <input type="text" name="telephone" value="<?= e($student['telephone']) ?>" placeholder="699 00 00 00"
              class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
          </div>
          <button class="btn-gold mt-2">Enregistrer les modifications</button>
        </form>
      </div>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
