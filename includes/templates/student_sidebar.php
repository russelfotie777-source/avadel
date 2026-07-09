<?php
$active = $active ?? '';
function snavlink($href, $label, $icon, $key, $active) {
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
      <p class="text-[11px] text-gold-300/80 uppercase tracking-wide mt-1">Espace étudiant</p>
    </div>
  </div>

  <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
    <?php snavlink(APP_URL.'/student/dashboard.php', 'Tableau de bord', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>', 'dashboard', $active); ?>
    <?php snavlink(APP_URL.'/student/mes-diplomes.php', 'Mes diplômes', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h1m5 12H6a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V18a2 2 0 01-2 2z"/></svg>', 'diplomes', $active); ?>
    <?php snavlink(APP_URL.'/student/mes-attestations.php', 'Mes attestations', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m0 0l-3-3m3 3l-3 3M4 19V5a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2H6a2 2 0 01-2-2z"/></svg>', 'attestations', $active); ?>
    <?php snavlink(APP_URL.'/student/notifications.php', 'Notifications', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>', 'notifications', $active); ?>
    <?php snavlink(APP_URL.'/student/profil.php', 'Mon profil', '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>', 'profil', $active); ?>
  </nav>

  <div class="p-4 border-t border-white/10">
    <a href="<?= APP_URL ?>/public/logout.php" class="sidebar-link text-red-300 hover:!bg-red-500/10">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      <span>Déconnexion</span>
    </a>
  </div>
</aside>
