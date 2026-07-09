<?php
require_once dirname(__DIR__) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();
$chain = new BlockchainSimulator($db);
$stats = $chain->networkStats();

$nbStudents = (int)$db->query("SELECT COUNT(*) c FROM students")->fetch()['c'];
$nbDiplomas = (int)$db->query("SELECT COUNT(*) c FROM diplomas")->fetch()['c'];
$nbCertifies = (int)$db->query("SELECT COUNT(*) c FROM certifications WHERE blockchain_status='confirmed'")->fetch()['c'];
$nbPending = (int)$db->query("SELECT COUNT(*) c FROM certifications WHERE blockchain_status='pending'")->fetch()['c'];
$nbAttestations = (int)$db->query("SELECT COUNT(*) c FROM attestations")->fetch()['c'];
$nbVerifications = (int)$db->query("SELECT COUNT(*) c FROM verifications")->fetch()['c'];

$mentions = $db->query("SELECT mention, COUNT(*) c FROM diplomas WHERE mention IS NOT NULL GROUP BY mention")->fetchAll();

$activity = $db->query("SELECT DATE(certified_at) d, COUNT(*) c FROM certifications WHERE certified_at IS NOT NULL AND certified_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) GROUP BY DATE(certified_at) ORDER BY d")->fetchAll();

$recentLogs = $db->query("SELECT l.*, a.username FROM activity_logs l LEFT JOIN admins a ON a.id = l.admin_id ORDER BY l.created_at DESC LIMIT 6")->fetchAll();

$pageTitle = "Tableau de bord";
$active = 'dashboard';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Tableau de bord";
      $topbarSubtitle = "Vue d'ensemble de l'écosystème Avadel";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-7xl mx-auto space-y-8">

      <!-- Cartes stats -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Bénéficiaires</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><span data-counter="<?= $nbStudents ?>">0</span></p>
        </div>
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Diplômes enregistrés</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><span data-counter="<?= $nbDiplomas ?>">0</span></p>
        </div>
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Certifiés / En cours</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><span class="text-emerald-600" data-counter="<?= $nbCertifies ?>">0</span> <span class="text-lg text-muted">/ <span data-counter="<?= $nbPending ?>">0</span></span></p>
        </div>
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Attestations IA émises</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><span data-counter="<?= $nbAttestations ?>">0</span></p>
        </div>
      </div>

      <!-- Etat réseau blockchain -->
      <div class="dark-card p-7 reveal">
        <div class="grain-overlay"></div>
        <div class="flex items-center justify-between flex-wrap gap-4 mb-5">
          <div>
            <p class="text-xs uppercase tracking-wide text-gold-300/80">État du réseau</p>
            <h3 class="font-display text-xl text-white mt-1"><?= e(APP_CHAIN_NAME) ?></h3>
          </div>
          <span class="pill bg-emerald-500/15 text-emerald-300 border-emerald-400/30"><span class="pulse-dot"></span> Opérationnel</span>
        </div>
        <div class="grid sm:grid-cols-4 gap-4 font-mono text-sm">
          <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Dernier bloc</p><p class="text-gold-300">#<?= e($stats['last_block']) ?></p></div>
          <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Temps moyen/bloc</p><p><?= e($stats['avg_block_time']) ?></p></div>
          <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Vérifications publiques</p><p><?= $nbVerifications ?></p></div>
          <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Contrat</p><p class="text-[11px] break-all"><?= e($stats['contract']) ?></p></div>
        </div>
        <div class="ledger-strip mt-6"><div class="ledger-track">
          <?php for ($i=0;$i<6;$i++): ?><div class="ledger-block">Bloc #<?= (int)$stats['last_block'] - $i ?></div><?php endfor; ?>
        </div></div>
      </div>

      <div class="grid lg:grid-cols-3 gap-6">
        <!-- Graphe activité -->
        <div class="lg:col-span-2 glass-card lift p-6 reveal" style="background:#fff">
          <h3 class="font-display text-lg text-ink-900 mb-4">Certifications confirmées (14 derniers jours)</h3>
          <canvas id="activityChart" height="110"></canvas>
        </div>
        <!-- Journal récent -->
        <div class="glass-card lift p-6 reveal" style="background:#fff">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-display text-lg text-ink-900">Activité récente</h3>
            <a href="<?= APP_URL ?>/admin/logs.php" class="text-xs text-gold-700 hover:underline">Tout voir</a>
          </div>
          <div class="space-y-3">
            <?php foreach ($recentLogs as $log): ?>
            <div class="text-sm border-b border-ink-900/5 pb-3 last:border-0">
              <p class="text-ink-900"><?= e($log['details'] ?: $log['action']) ?></p>
              <p class="text-xs text-muted mt-0.5"><?= e($log['username'] ?? 'Système') ?> · <?= time_ago($log['created_at']) ?></p>
            </div>
            <?php endforeach; ?>
            <?php if (empty($recentLogs)): ?><p class="text-sm text-muted text-center py-6">Aucune activité récente.</p><?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Répartition des mentions -->
      <div class="glass-card lift p-6 reveal" style="background:#fff">
        <h3 class="font-display text-lg text-ink-900 mb-4">Répartition des mentions</h3>
        <canvas id="mentionChart" height="90"></canvas>
      </div>

      <!-- Actions rapides -->
      <div class="grid sm:grid-cols-3 gap-5">
        <a href="<?= APP_URL ?>/admin/etudiants/import.php" class="reveal glass-card lift p-6 hover:shadow-xl transition group" style="background:#fff">
          <div class="w-11 h-11 rounded-xl bg-ink-900 text-gold-300 flex items-center justify-center mb-4 group-hover:scale-105 transition">📥</div>
          <p class="font-semibold text-ink-900">Importer des étudiants</p>
          <p class="text-sm text-muted mt-1">Via un fichier CSV, en masse</p>
        </a>
        <a href="<?= APP_URL ?>/admin/attestations/generer.php" class="reveal glass-card lift p-6 hover:shadow-xl transition group" style="background:#fff">
          <div class="w-11 h-11 rounded-xl bg-ink-900 text-gold-300 flex items-center justify-center mb-4 group-hover:scale-105 transition">✨</div>
          <p class="font-semibold text-ink-900">Générer une attestation</p>
          <p class="text-sm text-muted mt-1">Personnalisation par IA</p>
        </a>
        <a href="<?= APP_URL ?>/admin/diplomes/liste.php" class="reveal glass-card lift p-6 hover:shadow-xl transition group" style="background:#fff">
          <div class="w-11 h-11 rounded-xl bg-ink-900 text-gold-300 flex items-center justify-center mb-4 group-hover:scale-105 transition">🎓</div>
          <p class="font-semibold text-ink-900">Gérer les diplômes</p>
          <p class="text-sm text-muted mt-1">Ajouter, certifier, suivre</p>
        </a>
      </div>
    </main>
  </div>
</div>

<script src="<?= APP_URL ?>/assets/vendor/chart.umd.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
const activityLabels = <?= json_encode(array_column($activity, 'd')) ?>;
const activityData = <?= json_encode(array_map('intval', array_column($activity, 'c'))) ?>;
new Chart(document.getElementById('activityChart'), {
  type: 'line',
  data: { labels: activityLabels, datasets: [{ label: 'Certifications', data: activityData, borderColor:'#C9A227', backgroundColor:'rgba(201,162,39,.12)', fill:true, tension:.35, pointRadius:3 }] },
  options: { plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
});

const mentionLabels = <?= json_encode(array_column($mentions, 'mention')) ?>;
const mentionData = <?= json_encode(array_map('intval', array_column($mentions, 'c'))) ?>;
new Chart(document.getElementById('mentionChart'), {
  type: 'bar',
  data: { labels: mentionLabels, datasets: [{ label: 'Diplômes', data: mentionData, backgroundColor:'#0F2A52', borderRadius:8 }] },
  options: { plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
});
</script>
</body>
</html>
