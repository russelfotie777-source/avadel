<?php
$adminInfo = current_admin();
$active = $active ?? '';
function navlink($href, $label, $icon, $key, $active) {
    $isActive = $active === $key;
    echo '<a href="' . $href . '" class="sidebar-link ' . ($isActive ? 'active' : '') . '">' . $icon . '<span>' . $label . '</span></a>';
}
?>
<div id="sidebarOverlay" class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden"></div>
<aside id="appSidebar" class="fixed lg:static z-50 top-0 left-0 h-full w-72 bg-ink-900 -translate-x-full lg:translate-x-0 transition-transform duration-300 flex flex-col">
  <div class="px-6 py-6 flex items-center gap-3 border-b border-white/10">
    <img src="<?= APP_URL ?>/assets/img/logo.jpg" class="w-10 h-10 rounded-full ring-2 ring-gold-500/50 object-cover">
    <div>
      <p class="font-display text-white text-lg leading-none">Avadel</p>
      <p class="text-[11px] text-gold-300/80 uppercase tracking-wide mt-1">Administration</p>
    </div>
  </div>

  <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
    <p class="px-3 text-[11px] uppercase tracking-wider text-white/30 mb-2">Vue d'ensemble</p>
    <?php navlink(APP_URL.'/admin/dashboard.php', 'Tableau de bord', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>', 'dashboard', $active); ?>

    <p class="px-3 text-[11px] uppercase tracking-wider text-white/30 mb-2 mt-5">Diplômes</p>
    <?php navlink(APP_URL.'/admin/etudiants/liste.php', 'Étudiants', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-4a4 4 0 100-8 4 4 0 000 8zm6 4a4 4 0 10-8 0"/></svg>', 'etudiants', $active); ?>
    <?php navlink(APP_URL.'/admin/etudiants/import.php', 'Import CSV', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M4 8V6a2 2 0 012-2h12a2 2 0 012 2v2"/></svg>', 'import', $active); ?>
    <?php navlink(APP_URL.'/admin/diplomes/liste.php', 'Diplômes', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h1m5 12H6a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V18a2 2 0 01-2 2z"/></svg>', 'diplomes', $active); ?>

    <p class="px-3 text-[11px] uppercase tracking-wider text-white/30 mb-2 mt-5">Attestations IA</p>
    <?php navlink(APP_URL.'/admin/attestations/templates.php', 'Modèles', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 5a2 2 0 002 2h12a2 2 0 002-2M4 5v14a2 2 0 002 2h12a2 2 0 002-2V5"/></svg>', 'templates', $active); ?>
    <?php navlink(APP_URL.'/admin/attestations/generer.php', 'Générer', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'generer', $active); ?>
    <?php navlink(APP_URL.'/admin/attestations/liste.php', 'Attestations émises', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m0 0l-3-3m3 3l-3 3M4 19V5a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2H6a2 2 0 01-2-2z"/></svg>', 'attestations', $active); ?>

    <p class="px-3 text-[11px] uppercase tracking-wider text-white/30 mb-2 mt-5">Système</p>
    <?php navlink(APP_URL.'/admin/logs.php', 'Journal d\'activité', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'logs', $active); ?>
    <?php navlink(APP_URL.'/admin/parametres.php', 'Paramètres', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'parametres', $active); ?>
  </nav>

  <div class="p-4 border-t border-white/10">
    <a href="<?= APP_URL ?>/public/logout.php" class="sidebar-link text-red-300 hover:!bg-red-500/10">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      <span>Déconnexion</span>
    </a>
  </div>
</aside>
