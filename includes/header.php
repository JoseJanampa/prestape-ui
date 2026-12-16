<?php
require_once __DIR__ . '/datos.php';
$paginaActual = basename($_SERVER['PHP_SELF']);
$totalFavoritos = count($_SESSION['favoritos'] ?? []);
function claseActiva($archivo, $actual) {
    return $archivo === $actual 
        ? 'text-[#0F3D5E] font-semibold border-b-2 border-[#10B981] pb-1' 
        : 'text-slate-600 hover:text-[#0F3D5E] transition';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?? 'PrestaPe | Red Universitaria de Préstamo de Kits' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="text-slate-800 flex flex-col min-h-screen">

    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2.5 text-xl font-extrabold tracking-tight text-[#0F3D5E]">
                <span class="bg-[#0F3D5E] text-white w-9 h-9 rounded-xl flex items-center justify-center text-base font-extrabold shadow-sm">P</span>
                <span>Presta<span class="text-[#10B981]">Pe</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm">
                <a href="index.php" class="<?= claseActiva('index.php', $paginaActual) ?>">Inicio</a>
                <a href="explorar.php" class="<?= claseActiva('explorar.php', $paginaActual) ?>">Explorar Kits</a>
                <a href="favoritos.php" class="inline-flex items-center gap-1.5 <?= claseActiva('favoritos.php', $paginaActual) ?>">
                    <span>Guardados</span>
                    <span id="badge-fav-desktop" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-600 <?= $totalFavoritos > 0 ? '' : 'hidden' ?>">
                        <?= $totalFavoritos ?>
                    </span>
                </a>
                <a href="publicar.php" class="<?= claseActiva('publicar.php', $paginaActual) ?>">Publicar Kit</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <?php if (isset($_SESSION['usuario'])): ?>
                    <a href="mis-alquileres.php" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold bg-[#D1FAE5] text-[#0F3D5E] px-3 py-1.5 rounded-full hover:bg-emerald-200 transition">
                        ● <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?><?= !empty($_SESSION['usuario']['universidad']) ? ' • ' . htmlspecialchars($_SESSION['usuario']['universidad']) : '' ?> (Panel)
                    </a>
                    <a href="index.php?logout=1" class="text-xs font-medium text-slate-500 hover:text-red-600 px-2 py-1.5">
                        Salir
                    </a>
                <?php else: ?>
                    <a href="login.php" class="text-sm font-semibold text-[#0F3D5E] hover:bg-slate-100 px-3.5 py-2 rounded-xl transition">
                        Ingresar
                    </a>
                <?php endif; ?>

                <a href="publicar.php" class="bg-[#0F3D5E] text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-[#1E3A5F] transition shadow-sm">
                    + Publicar
                </a>

                <button id="btn-menu-movil" type="button" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="menu-movil" class="hidden md:hidden bg-white border-b border-slate-200 px-4 py-3 space-y-2 text-sm">
            <a href="index.php" class="block py-2 font-medium text-slate-700">Inicio</a>
            <a href="explorar.php" class="block py-2 font-medium text-slate-700">Explorar Kits</a>
            <a href="favoritos.php" class="flex items-center justify-between py-2 font-medium text-slate-700">
                <span>Guardados</span>
                <span id="badge-fav-movil" class="text-xs font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-600 <?= $totalFavoritos > 0 ? '' : 'hidden' ?>">
                    <?= $totalFavoritos ?>
                </span>
            </a>
            <a href="publicar.php" class="block py-2 font-medium text-slate-700">Publicar Kit</a>
            <?php if (isset($_SESSION['usuario'])): ?>
                <a href="mis-alquileres.php" class="block py-2 font-semibold text-[#10B981]">Mi Panel (Alquileres)</a>
            <?php else: ?>
                <a href="login.php" class="block py-2 font-semibold text-[#0F3D5E]">Acceso Institucional (.edu.pe)</a>
            <?php endif; ?>
        </div>
    </header>

    <script>
        document.getElementById('btn-menu-movil')?.addEventListener('click', () => {
            document.getElementById('menu-movil').classList.toggle('hidden');
        });

        async function toggleFavorito(btn, kitId) {
            try {
                const res = await fetch('includes/datos.php?toggle_fav=' + kitId);
                const data = await res.json();
                if (data.requiere_login) {
                    window.location.href = 'login.php';
                    return;
                }
                
                if (!data.ok) return;

                const svg = btn.querySelector('svg');
                if (data.guardado) {
                    svg.classList.remove('text-slate-600', 'fill-none');
                    svg.classList.add('text-rose-500', 'fill-rose-500');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    svg.classList.remove('text-rose-500', 'fill-rose-500');
                    svg.classList.add('text-slate-600', 'fill-none');
                    btn.setAttribute('aria-pressed', 'false');
                }

                ['badge-fav-desktop', 'badge-fav-movil', 'badge-fav-bottom'].forEach(id => {
                    const b = document.getElementById(id);
                    if (!b) return;
                    b.textContent = data.total;
                    b.classList.toggle('hidden', data.total === 0);
                });
            } catch (e) {
                console.error(e);
            }
        }
    </script>

    <main class="flex-grow">