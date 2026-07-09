<?php
require_once dirname(__DIR__) . '/config/config.php';
$db = getDB();
$chain = new BlockchainSimulator($db);

$code = trim($_GET['code'] ?? '');
$result = null;
$record = null;

if ($code !== '') {

    $stmt = $db->prepare("
        SELECT c.*, d.filiere, d.specialite, d.niveau, d.institution, d.annee_academique, d.mention, d.moyenne, d.date_delivrance,
               s.nom, s.prenom, s.matricule
        FROM certifications c
        JOIN diplomas d ON d.id = c.diploma_id
        JOIN students s ON s.id = d.student_id
        WHERE c.hash = ?
        LIMIT 1
    ");
    $stmt->execute([$code]);
    $record = $stmt->fetch();

    if ($record) {
        $result = 'diploma';
        $chain->logVerification($record['id'], $record['blockchain_status'] === 'confirmed' ? 'valid' : 'pending');
    } else {

        $stmt = $db->prepare("
            SELECT a.*, s.nom, s.prenom, s.matricule, t.institution_name, t.theme_color_primary, t.theme_color_secondary
            FROM attestations a
            JOIN students s ON s.id = a.student_id
            JOIN attestation_templates t ON t.id = a.template_id
            WHERE a.hash = ?
            LIMIT 1
        ");
        $stmt->execute([$code]);
        $record = $stmt->fetch();
        if ($record) $result = 'attestation';
    }
}

$pageTitle = "Vérification de certificat";
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper-dim min-h-screen">
<?php include __DIR__ . '/../includes/templates/public_nav.php'; ?>

<div class="max-w-3xl mx-auto px-6 pt-36 pb-24">
  <div class="text-center mb-10">
    <span class="text-xs font-semibold tracking-widest uppercase text-gold-700">AvadelChain Explorer</span>
    <h1 class="font-display text-4xl font-semibold text-ink-900 mt-3">Vérifier un certificat</h1>
    <p class="text-muted mt-3">Entrez le code de vérification imprimé sous le QR code, ou scannez-le directement.</p>
  </div>

  <form method="get" class="flex flex-col sm:flex-row gap-3 mb-12">
    <input type="text" name="code" value="<?= e($code) ?>" placeholder="Ex : 9f2c81b4a7e0d3c5..."
      class="flex-1 px-5 py-4 rounded-full border border-ink-900/15 font-mono text-sm bg-white focus:outline-none focus:ring-2 focus:ring-gold-500">
    <button class="btn-navy justify-center">Vérifier</button>
  </form>

  <?php if ($code !== '' && !$record): ?>
    <div class="glass-card lift p-10 text-center border-red-200" style="background:rgba(255,255,255,.9)">
      <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto text-2xl">✕</div>
      <h2 class="font-display text-2xl text-ink-900 mt-5">Certificat introuvable</h2>
      <p class="text-muted mt-2">Aucun enregistrement ne correspond à ce code sur <?= APP_NAME ?>Chain. Vérifiez le code saisi ou contactez l'émetteur du document.</p>
    </div>

  <?php elseif ($result === 'diploma'): ?>
    <?php $badge = badge_statut($record['blockchain_status']); ?>
    <div class="dark-card p-9 overflow-hidden relative">
      <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
        <span class="pill <?= $record['blockchain_status'] === 'confirmed' ? 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30' : 'bg-amber-500/15 text-amber-300 border-amber-400/30' ?>">
          <span class="pulse-dot <?= $record['blockchain_status'] !== 'confirmed' ? 'amber' : '' ?>"></span> <?= e($badge[0]) ?>
        </span>
        <span class="font-mono text-xs text-white/40">Diplôme #<?= (int)$record['diploma_id'] ?></span>
      </div>

      <div class="text-center mb-8">
        <div class="seal mx-auto mb-4"><svg viewBox="0 0 24 24" fill="none" stroke="#0A1628" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
        <h2 class="font-display text-2xl text-white"><?= e($record['prenom'] . ' ' . $record['nom']) ?></h2>
        <p class="text-white/60 text-sm mt-1">Matricule <?= e($record['matricule']) ?></p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4 font-mono text-sm">
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Diplôme</p><p><?= e($record['niveau']) ?> — <?= e($record['filiere']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Établissement</p><p><?= e($record['institution']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Mention</p><p><?= e($record['mention'] ?: '—') ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Année académique</p><p><?= e($record['annee_academique']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4 sm:col-span-2"><p class="text-white/40 text-xs uppercase mb-1">Hash de certification</p><p class="break-all text-gold-300"><?= e($record['hash']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Transaction</p><p class="break-all"><?= e(substr($record['blockchain_tx_hash'],0,20)) ?>…</p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Bloc</p><p>#<?= e($record['block_number'] ?: '—') ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Réseau</p><p><?= e($record['network_chain']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Contrat</p><p class="break-all text-[11px]"><?= e($record['smart_contract_address']) ?></p></div>
      </div>

      <?php if (!empty($record['pdf_path'])): ?>
      <a href="<?= APP_URL ?>/<?= e($record['pdf_path']) ?>" target="_blank" class="btn-gold w-full justify-center mt-8">Télécharger le diplôme certifié (PDF)</a>
      <?php endif; ?>
    </div>

  <?php elseif ($result === 'attestation'): ?>
    <?php $badge = badge_statut($record['blockchain_status']); ?>
    <div class="dark-card p-9 overflow-hidden relative">
      <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
        <span class="pill <?= $record['blockchain_status'] === 'confirmed' ? 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30' : 'bg-amber-500/15 text-amber-300 border-amber-400/30' ?>">
          <span class="pulse-dot <?= $record['blockchain_status'] !== 'confirmed' ? 'amber' : '' ?>"></span> <?= e($badge[0]) ?>
        </span>
        <span class="font-mono text-xs text-white/40">Attestation #<?= (int)$record['id'] ?></span>
      </div>
      <div class="text-center mb-8">
        <span class="inline-block mb-3 pill bg-cyan-500/15 text-cyan-300 border-cyan-400/30">✨ Personnalisé par IA</span>
        <h2 class="font-display text-2xl text-white"><?= e($record['prenom'] . ' ' . $record['nom']) ?></h2>
        <p class="text-white/60 text-sm mt-1"><?= e($record['institution_name']) ?></p>
      </div>
      <div class="bg-white/5 rounded-xl p-5 text-white/80 text-sm leading-relaxed mb-4"><?= e($record['description_competences']) ?></div>
      <div class="grid sm:grid-cols-2 gap-4 font-mono text-sm">
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Certification</p><p><?= e($record['intitule_certification']) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Mention</p><p><?= e($record['mention'] ?: '—') ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Date d'obtention</p><p><?= e(format_date_fr($record['date_obtention'])) ?></p></div>
        <div class="bg-white/5 rounded-xl p-4"><p class="text-white/40 text-xs uppercase mb-1">Bloc</p><p>#<?= e($record['block_number'] ?: '—') ?></p></div>
        <div class="bg-white/5 rounded-xl p-4 sm:col-span-2"><p class="text-white/40 text-xs uppercase mb-1">Hash de certification</p><p class="break-all text-gold-300"><?= e($record['hash']) ?></p></div>
      </div>
      <?php if (!empty($record['pdf_path'])): ?>
      <a href="<?= APP_URL ?>/<?= e($record['pdf_path']) ?>" target="_blank" class="btn-gold w-full justify-center mt-8">Télécharger l'attestation (PDF)</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="glass-card lift p-10 text-center" style="background:rgba(255,255,255,.85)">
      <div class="ledger-strip mb-6"><div class="ledger-track">
        <div class="ledger-block" style="color:#8a6c14;border-color:rgba(201,162,39,.5)">Bloc #18450231</div>
        <div class="ledger-block" style="color:#8a6c14;border-color:rgba(201,162,39,.5)">Bloc #18450232</div>
        <div class="ledger-block" style="color:#8a6c14;border-color:rgba(201,162,39,.5)">Bloc #18450233</div>
      </div></div>
      <p class="text-muted">En attente d'un code de vérification. Le résultat s'affichera ici.</p>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/templates/public_footer.php'; ?>
</body>
</html>
