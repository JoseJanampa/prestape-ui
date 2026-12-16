</main>

    <!-- Barra inferior móvil (solo visible en celular) -->
    <?php
        $pag = basename($_SERVER['PHP_SELF']);
        $totFavFooter = count($_SESSION['favoritos'] ?? []);
    ?>
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-slate-200 px-2 py-1.5 flex items-center justify-around text-[11px] font-medium shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
        <a href="index.php" class="flex flex-col items-center gap-0.5 py-1 px-2 <?= $pag === 'index.php' ? 'text-[#0F3D5E] font-bold' : 'text-slate-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Inicio</span>
        </a>

        <a href="favoritos.php" class="relative flex flex-col items-center gap-0.5 py-1 px-2 <?= $pag === 'favoritos.php' ? 'text-[#0F3D5E] font-bold' : 'text-slate-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            <span id="badge-fav-bottom" class="absolute top-0.5 right-2.5 text-[9px] font-bold px-1.5 rounded-full bg-rose-500 text-white <?= $totFavFooter > 0 ? '' : 'hidden' ?>">
                <?= $totFavFooter ?>
            </span>
            <span>Guardados</span>
        </a>

        <a href="publicar.php" class="flex flex-col items-center -mt-5">
            <span class="w-12 h-12 rounded-2xl bg-[#0F3D5E] text-white flex items-center justify-center shadow-lg border-4 border-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </span>
            <span class="mt-0.5 text-[#0F3D5E] font-bold">Publicar</span>
        </a>

        <a href="explorar.php" class="flex flex-col items-center gap-0.5 py-1 px-2 <?= $pag === 'explorar.php' ? 'text-[#0F3D5E] font-bold' : 'text-slate-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <span>Explorar</span>
        </a>

        <a href="<?= isset($_SESSION['usuario']) ? 'mis-alquileres.php' : 'login.php' ?>" class="flex flex-col items-center gap-0.5 py-1 px-2 <?= ($pag === 'login.php' || $pag === 'mis-alquileres.php') ? 'text-[#0F3D5E] font-bold' : 'text-slate-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Perfil</span>
        </a>
    </nav>

    <footer class="bg-white border-t border-slate-200 mt-16 pb-20 md:pb-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row justify-between items-center text-sm text-slate-500 gap-4">
            <p>&copy; <?= date('Y') ?> PrestaPe — Plataforma de préstamo académico entre estudiantes.</p>
            <div class="flex gap-6">
                <a href="explorar.php" class="hover:text-slate-800 transition">Catálogo</a>
                <a href="publicar.php" class="hover:text-slate-800 transition">Publicar</a>
            </div>
        </div>
    </footer>
</body>
</html>