<?php
require_once dirname(__DIR__) . '/config/config.php';
$db = getDB();
$chain = new BlockchainSimulator($db);
$stats = $chain->networkStats();
$nbStudents = (int)$db->query("SELECT COUNT(*) c FROM students")->fetch()['c'];
$nbAttestations = (int)$db->query("SELECT COUNT(*) c FROM attestations")->fetch()['c'];

$pageTitle = "Certification de diplômes & attestations par la blockchain et l'IA";
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">

<?php include __DIR__ . '/../includes/templates/public_nav.php'; ?>

<!-- ============ HERO ============ -->
<header class="relative overflow-hidden bg-ink-900 pt-40 pb-28">
  <div class="mesh-hero"></div>
  <div class="grain-overlay"></div>
  <div class="absolute inset-0 opacity-40" style="background:radial-gradient(ellipse at 20% 0%, rgba(201,162,39,.18), transparent 55%), radial-gradient(ellipse at 90% 30%, rgba(22,56,107,.6), transparent 60%);"></div>
  <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size:44px 44px;"></div>

  <div class="max-w-7xl mx-auto px-6 relative grid lg:grid-cols-2 gap-16 items-center">
    <div>
      <span class="reveal inline-flex items-center gap-2 text-xs font-semibold tracking-widest uppercase text-gold-300 border border-gold-500/40 rounded-full px-4 py-1.5">
        <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span> Certification &amp; Personnalisation IA
      </span>
      <h1 class="reveal font-display text-5xl md:text-6xl font-semibold text-white leading-[1.05] mt-6">
        La confiance,<br><span class="text-gold-300">certifiée</span> pour la vie.
      </h1>
      <p class="reveal text-white/70 text-lg mt-6 max-w-lg leading-relaxed">
        Avadel n'émet pas vos diplômes — vos établissements le font déjà très bien.
        Nous y apposons une <strong class="text-white">preuve d'authenticité inviolable</strong>,
        et donnons aux académies privées des attestations <strong class="text-white">magnifiques,
        personnalisées par l'IA</strong>, vérifiables en quelques secondes, partout dans le monde.
      </p>
      <div class="reveal flex flex-wrap gap-4 mt-9">
        <a href="<?= APP_URL ?>/public/login-etudiant.php" class="btn-gold">
          Faire certifier mon diplôme
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="<?= APP_URL ?>/public/verify.php" class="btn-outline-light">Vérifier un certificat</a>
      </div>

      <div class="reveal grid grid-cols-3 gap-6 mt-14 max-w-md">
        <div>
          <div class="font-display text-3xl text-white font-semibold"><span data-counter="<?= $nbStudents ?>">0</span>+</div>
          <div class="text-white/50 text-xs mt-1 uppercase tracking-wide">Bénéficiaires</div>
        </div>
        <div>
          <div class="font-display text-3xl text-white font-semibold"><span data-counter="<?= $stats['total_confirmed'] ?>">0</span></div>
          <div class="text-white/50 text-xs mt-1 uppercase tracking-wide">Certifications confirmées</div>
        </div>
        <div>
          <div class="font-display text-3xl text-white font-semibold"><span data-counter="<?= $nbAttestations ?>">0</span></div>
          <div class="text-white/50 text-xs mt-1 uppercase tracking-wide">Attestations IA</div>
        </div>
      </div>
    </div>

    <!-- Carte certificat 3D -->
    <div class="reveal tilt-wrap hidden lg:block">
      <div class="tilt-card mx-auto w-[420px]">
        <div class="cert-frame shadow-2xl p-8" style="--cert-secondary:#C9A227;">
          <div class="cert-corner tl"></div><div class="cert-corner tr"></div>
          <div class="cert-corner bl"></div><div class="cert-corner br"></div>
          <div class="relative z-10 text-center px-4 py-6">
            <p class="font-mono text-[10px] tracking-widest text-ink-800/60 uppercase">Avadel · Certificat Numérique</p>
            <h3 class="font-display text-2xl text-ink-900 mt-3">Diplôme de Licence</h3>
            <p class="text-sm text-ink-800/70 mt-1">Génie Informatique — Mention Bien</p>
            <div class="flex justify-center my-5"><div class="seal">
              <svg viewBox="0 0 24 24" fill="none" stroke="#0A1628" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div></div>
            <p class="font-display text-lg text-ink-900">Pierre Kamgue</p>
            <div class="flex items-center justify-center gap-2 mt-4 pill bg-emerald-50 border-emerald-300 text-emerald-700 mx-auto w-fit">
              <span class="pulse-dot"></span> Confirmé sur AvadelChain
            </div>
            <p class="font-mono text-[9px] text-ink-800/40 mt-3 break-all">0x7a1f...e93c4 · Bloc #18450231</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-6 mt-16">
    <div class="ledger-strip">
      <div class="ledger-track">
        <div class="ledger-block">✓ Bloc #18450228 — Licence GI</div>
        <div class="ledger-block">✓ Bloc #18450229 — Attestation IA</div>
        <div class="ledger-block">✓ Bloc #18450230 — Master GE</div>
        <div class="ledger-block">✓ Bloc #18450231 — DUT Mécanique</div>
        <div class="ledger-block">✓ Bloc #18450232 — Certificat Excellence</div>
      </div>
    </div>
  </div>
</header>

<!-- ============ COMMENT ÇA MARCHE ============ -->
<section id="comment" class="py-24 max-w-7xl mx-auto px-6">
  <div class="text-center max-w-2xl mx-auto reveal">
    <span class="text-xs font-semibold tracking-widest uppercase text-gold-700">Le parcours</span>
    <h2 class="font-display text-4xl font-semibold text-ink-900 mt-3">Un écosystème pensé pour deux publics</h2>
    <p class="text-muted mt-4">Étudiants pré-inscrits par leur établissement, et académies privées qui personnalisent leurs propres attestations.</p>
  </div>

  <div class="grid md:grid-cols-3 gap-6 mt-16">
    <div class="reveal glass-card lift p-8">
      <div class="w-12 h-12 rounded-xl bg-ink-900 flex items-center justify-center text-gold-300 font-display text-lg mb-5">1</div>
      <h3 class="font-semibold text-lg text-ink-900">Pré-inscription</h3>
      <p class="text-sm text-muted mt-2 leading-relaxed">L'administration importe la liste des étudiants en un clic via CSV (ou les ajoute manuellement), avec matricule et informations académiques.</p>
    </div>
    <div class="reveal glass-card lift p-8">
      <div class="w-12 h-12 rounded-xl bg-ink-900 flex items-center justify-center text-gold-300 font-display text-lg mb-5">2</div>
      <h3 class="font-semibold text-lg text-ink-900">Connexion &amp; dépôt</h3>
      <p class="text-sm text-muted mt-2 leading-relaxed">L'étudiant se connecte avec matricule + nom, dépose le PDF de son diplôme officiel et demande sa certification.</p>
    </div>
    <div class="reveal glass-card lift p-8">
      <div class="w-12 h-12 rounded-xl bg-ink-900 flex items-center justify-center text-gold-300 font-display text-lg mb-5">3</div>
      <h3 class="font-semibold text-lg text-ink-900">Certification &amp; vérification</h3>
      <p class="text-sm text-muted mt-2 leading-relaxed">Un hash unique est ancré sur AvadelChain, un QR code est généré : n'importe qui peut vérifier l'authenticité en le scannant.</p>
    </div>
  </div>
</section>

<!-- ============ DIPLÔMES ============ -->
<section id="diplomes" class="py-24 bg-ink-900 relative overflow-hidden">
  <div class="absolute inset-0 opacity-30" style="background:radial-gradient(circle at 80% 20%, rgba(201,162,39,.15), transparent 50%)"></div>
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center relative">
    <div class="reveal order-2 lg:order-1">
      <div class="dark-card p-8">
        <p class="font-mono text-xs text-gold-300/80">// certification.status</p>
        <div class="mt-4 space-y-3 font-mono text-sm">
          <div class="flex justify-between border-b border-white/10 pb-3"><span class="text-white/50">Hash</span><span class="text-gold-300">0x9f2c...b41a</span></div>
          <div class="flex justify-between border-b border-white/10 pb-3"><span class="text-white/50">Réseau</span><span>AvadelChain</span></div>
          <div class="flex justify-between border-b border-white/10 pb-3"><span class="text-white/50">Bloc</span><span>#18450231</span></div>
          <div class="flex justify-between"><span class="text-white/50">Statut</span><span class="text-emerald-400 flex items-center gap-2"><span class="pulse-dot"></span>confirmed</span></div>
        </div>
      </div>
    </div>
    <div class="reveal order-1 lg:order-2">
      <span class="text-xs font-semibold tracking-widest uppercase text-gold-300">Pour les universités &amp; instituts</span>
      <h2 class="font-display text-4xl font-semibold text-white mt-3">Certification de diplômes</h2>
      <p class="text-white/70 mt-5 leading-relaxed">Le ministère et votre établissement délivrent le diplôme — Avadel y ajoute une couche de confiance : chaque diplôme est hashé, horodaté et ancré de façon simulée sur une blockchain, avec un QR code de vérification public. Aucune modification n'est possible sans invalider la preuve.</p>
      <ul class="mt-6 space-y-3 text-sm text-white/80">
        <li class="flex gap-3"><span class="text-gold-300">✓</span> Import CSV en masse ou ajout manuel des étudiants</li>
        <li class="flex gap-3"><span class="text-gold-300">✓</span> Dépôt du diplôme officiel au format PDF</li>
        <li class="flex gap-3"><span class="text-gold-300">✓</span> Génération automatique du QR code &amp; de la page de vérification</li>
        <li class="flex gap-3"><span class="text-gold-300">✓</span> Historique complet et infalsifiable des vérifications</li>
      </ul>
    </div>
  </div>
</section>

<!-- ============ ATTESTATIONS ============ -->
<section id="attestations" class="py-24 max-w-7xl mx-auto px-6">
  <div class="grid lg:grid-cols-2 gap-16 items-center">
    <div class="reveal">
      <span class="text-xs font-semibold tracking-widest uppercase text-gold-700">Pour les académies &amp; instituts privés</span>
      <h2 class="font-display text-4xl font-semibold text-ink-900 mt-3">Attestations personnalisées par l'IA</h2>
      <p class="text-muted mt-5 leading-relaxed">Créez un modèle unique aux couleurs de votre académie, puis laissez l'intelligence artificielle rédiger une description valorisante et adaptée à chaque bénéficiaire — texte, mention et mise en page s'accordent automatiquement pour produire un certificat élégant, prêt à être imprimé ou partagé.</p>
      <ul class="mt-6 space-y-3 text-sm text-ink-800">
        <li class="flex gap-3"><span class="text-gold-700">✓</span> Modèles personnalisables : couleurs, police, signature, sceau</li>
        <li class="flex gap-3"><span class="text-gold-700">✓</span> Génération de texte par IA adaptée au score et au parcours</li>
        <li class="flex gap-3"><span class="text-gold-700">✓</span> QR code de vérification blockchain intégré</li>
        <li class="flex gap-3"><span class="text-gold-700">✓</span> Export PDF haute qualité, prêt à l'impression</li>
      </ul>
      <a href="<?= APP_URL ?>/public/login-admin.php" class="btn-navy mt-8">Créer mon académie</a>
    </div>
    <div class="reveal">
      <div class="cert-frame shadow-2xl p-10" style="--cert-secondary:#06B6D4; background:linear-gradient(160deg,#fff,#F0FBFF);">
        <div class="cert-corner tl" style="border-color:#06B6D4"></div><div class="cert-corner tr" style="border-color:#06B6D4"></div>
        <div class="cert-corner bl" style="border-color:#06B6D4"></div><div class="cert-corner br" style="border-color:#06B6D4"></div>
        <div class="text-center py-4 relative z-10">
          <p class="font-mono text-[10px] tracking-widest text-ink-800/50 uppercase">Institut Privé d'Excellence</p>
          <h3 class="font-display text-2xl text-ink-900 mt-4">Attestation de Réussite</h3>
          <p class="text-sm text-ink-800/70 mt-2 max-w-xs mx-auto leading-relaxed">« …a suivi avec un niveau remarquable la formation en Développement Web, démontrant des aptitudes exceptionnelles… »</p>
          <p class="font-display text-lg text-ink-900 mt-5">Aïcha Belmonte</p>
          <span class="inline-block mt-2 pill bg-cyan-50 border-cyan-300 text-cyan-700">✨ Personnalisé par IA</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ VÉRIFICATION CTA ============ -->
<section class="py-20 bg-paper-dim">
  <div class="max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display text-3xl font-semibold text-ink-900">Vérifier l'authenticité d'un document</h2>
    <p class="text-muted mt-3">Scannez un QR code ou saisissez le code de vérification imprimé sur le certificat.</p>
    <form action="<?= APP_URL ?>/public/verify.php" method="get" class="mt-8 flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
      <input type="text" name="code" placeholder="Ex : 9f2c81b4a7e0..." class="flex-1 px-5 py-3.5 rounded-full border border-ink-900/15 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-gold-500">
      <button class="btn-gold justify-center">Vérifier</button>
    </form>
  </div>
</section>

<?php include __DIR__ . '/../includes/templates/public_footer.php'; ?>
</body>
</html>
