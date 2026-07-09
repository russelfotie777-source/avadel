<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$formError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $formError = "Session expirée, réessayez.";
    } else {
        $institution = trim($_POST['institution_name'] ?? '');
        if ($institution === '') {
            $formError = "Le nom de l'institution est obligatoire.";
        } else {
            $logoPath = null;
            if (!empty($_FILES['logo']['name'])) {
                $up = upload_file('logo', UPLOAD_PATH . '/templates_bg', ALLOWED_IMG_TYPES, 'logo');
                if ($up['ok']) $logoPath = 'uploads/templates_bg/' . $up['filename'];
            }
            $ai = new AIPersonalizer($db);
            $palette = $ai->suggestPalette($_POST['background_pattern'] ?? 'prestige');

            $stmt = $db->prepare("INSERT INTO attestation_templates
                (institution_name, nom_modele, theme_color_primary, theme_color_secondary, theme_color_accent, background_pattern, font_family, logo_path, signataire_nom, signataire_titre, created_at)
                VALUES (?,?,?,?,?,?,?,?,?,?,NOW())");
            $stmt->execute([
                $institution,
                trim($_POST['nom_modele'] ?? '') ?: 'Modèle standard',
                $_POST['theme_color_primary'] ?? $palette['primary'],
                $_POST['theme_color_secondary'] ?? $palette['secondary'],
                $palette['accent'],
                $_POST['background_pattern'] ?? 'prestige',
                $_POST['font_family'] ?? 'Fraunces',
                $logoPath,
                trim($_POST['signataire_nom'] ?? '') ?: null,
                trim($_POST['signataire_titre'] ?? '') ?: null,
            ]);
            log_activity($admin['id'], 'add_template', "Création du modèle d'attestation pour $institution");
            flash('success', "Modèle « $institution » créé avec succès.");
            redirect(APP_URL . '/admin/attestations/templates.php');
        }
    }
}

if (isset($_GET['delete']) && csrf_check($_GET['csrf'] ?? '')) {
    $db->prepare("DELETE FROM attestation_templates WHERE id = ?")->execute([(int)$_GET['delete']]);
    flash('success', 'Modèle supprimé.');
    redirect(APP_URL . '/admin/attestations/templates.php');
}

$templates = $db->query("SELECT * FROM attestation_templates ORDER BY created_at DESC")->fetchAll();

$pageTitle = "Modèles d'attestation";
$active = 'templates';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Modèles d'attestation";
      $topbarSubtitle = "Personnalisez l'identité visuelle de chaque académie";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-7xl mx-auto space-y-6">
      <?php if ($msg = flash('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3"><?= e($msg) ?></div>
      <?php endif; ?>

      <div class="flex justify-end">
        <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="btn-gold text-sm">+ Nouveau modèle</button>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($templates as $t): ?>
        <div class="glass-card lift overflow-hidden" style="background:#fff">
          <div class="cert-frame p-6" style="--cert-secondary:<?= e($t['theme_color_secondary']) ?>; background:linear-gradient(160deg,#fff,<?= e($t['theme_color_accent']) ?>44); height:190px;">
            <div class="cert-corner tl" style="border-color:<?= e($t['theme_color_secondary']) ?>"></div>
            <div class="cert-corner tr" style="border-color:<?= e($t['theme_color_secondary']) ?>"></div>
            <div class="cert-corner bl" style="border-color:<?= e($t['theme_color_secondary']) ?>"></div>
            <div class="cert-corner br" style="border-color:<?= e($t['theme_color_secondary']) ?>"></div>
            <div class="relative z-10 h-full flex flex-col items-center justify-center text-center">
              <p class="font-mono text-[9px] uppercase tracking-widest" style="color:<?= e($t['theme_color_primary']) ?>99"><?= e($t['institution_name']) ?></p>
              <p class="font-display text-lg mt-2" style="color:<?= e($t['theme_color_primary']) ?>; font-family:'<?= e($t['font_family']) ?>',serif;">Attestation</p>
              <div class="w-10 h-10 rounded-full mt-2" style="background:radial-gradient(circle at 35% 30%,<?= e($t['theme_color_secondary']) ?>,<?= e($t['theme_color_primary']) ?>)"></div>
            </div>
          </div>
          <div class="p-5">
            <p class="font-semibold text-ink-900"><?= e($t['nom_modele']) ?></p>
            <p class="text-xs text-muted mt-1">Police : <?= e($t['font_family']) ?> · Style : <?= e($t['background_pattern']) ?></p>
            <?php if ($t['signataire_nom']): ?><p class="text-xs text-muted mt-1">Signataire : <?= e($t['signataire_nom']) ?>, <?= e($t['signataire_titre']) ?></p><?php endif; ?>
            <div class="flex gap-3 mt-4">
              <a href="<?= APP_URL ?>/admin/attestations/generer.php?template_id=<?= $t['id'] ?>" class="text-xs text-gold-700 hover:underline">Utiliser ce modèle</a>
              <a href="?delete=<?= $t['id'] ?>&csrf=<?= csrf_token() ?>" onclick="return confirm('Supprimer ce modèle ?')" class="text-xs text-red-500 hover:underline ml-auto">Supprimer</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </main>
  </div>
</div>

<!-- Modal nouveau modèle -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-6 overflow-y-auto">
  <div class="bg-white rounded-2xl w-full max-w-2xl p-7 relative my-10">
    <button onclick="document.getElementById('addModal').classList.add('hidden')" class="absolute top-5 right-5 text-muted hover:text-ink-900">✕</button>
    <h3 class="font-display text-xl text-ink-900 mb-5">Créer un modèle d'attestation</h3>
    <?php if ($formError): ?><div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-4"><?= e($formError) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <div class="grid grid-cols-2 gap-3">
        <input required name="institution_name" placeholder="Nom de l'académie / institut" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input name="nom_modele" placeholder="Nom du modèle (ex: Prestige Doré)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div class="grid grid-cols-3 gap-3 items-center">
        <div>
          <label class="text-xs text-muted">Couleur primaire</label>
          <input type="color" name="theme_color_primary" value="#0A1F44" class="w-full h-11 rounded-xl border border-ink-900/15">
        </div>
        <div>
          <label class="text-xs text-muted">Couleur secondaire (or/accent)</label>
          <input type="color" name="theme_color_secondary" value="#C9A227" class="w-full h-11 rounded-xl border border-ink-900/15">
        </div>
        <div>
          <label class="text-xs text-muted">Style</label>
          <select name="background_pattern" class="w-full px-3 py-2.5 rounded-xl border border-ink-900/15">
            <option value="prestige">Prestige</option>
            <option value="moderne">Moderne</option>
            <option value="academique">Académique</option>
            <option value="elegant">Élégant</option>
          </select>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <select name="font_family" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
          <option value="Fraunces">Fraunces (élégante)</option>
          <option value="Playfair Display">Playfair Display (classique)</option>
          <option value="Poppins">Poppins (moderne)</option>
          <option value="IBM Plex Mono">IBM Plex Mono (technique)</option>
        </select>
        <div>
          <label class="text-xs text-muted">Logo de l'institution (optionnel)</label>
          <input type="file" name="logo" accept="image