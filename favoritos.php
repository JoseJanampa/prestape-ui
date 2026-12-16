<?php
require_once 'includes/datos.php';
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$tituloPagina = "Kits Guardados | PrestaPe";
include 'includes/header.php';

$idsFavoritos = $_SESSION['favoritos'] ?? [];
$kitsGuardados = array_filter($_SESSION['kits'] ?? [], function ($k) use ($idsFavoritos) {
    return in_array((int)($k['id'] ?? 0), $idsFavoritos, true);
});
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Kits guardados</h1>
            <p class="text-slate-600 mt-1">Guarda los equipos que necesitarás este ciclo para reservarlos rápido.</p>
        </div>
        <a href="explorar.php" class="text-sm font-semibold text-[#0F3D5E] hover:underline">
            &larr; Seguir explorando
        </a>
    </div>

    <?php if (empty($kitsGuardados)): ?>
        <div class="text-center p-12 bg-white border border-dashed border-slate-300 rounded-2xl">
            <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-[#0F3D5E]">Aún no tienes kits guardados</h2>
            <p class="text-sm text-slate-500 mt-1">Pulsa el ícono de corazón en cualquier kit del catálogo para añadirlo aquí.</p>
            <a href="explorar.php" class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-[#0F3D5E] text-white text-sm font-semibold hover:bg-[#1E3A5F] transition">
                Explorar kits disponibles
            </a>
        </div>
    <?php else: ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($kitsGuardados as $kit):
                $idKit  = (int)$kit['id'];
                $sem    = (float)$kit['precio_semanal'];
                $nuevo  = (float)$kit['precio_nuevo'];
                $ahorro = calcularAhorro($sem, $nuevo);
                $disp   = ($kit['estado'] === 'Disponible');
            ?>
            <article class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="relative h-48 bg-slate-200">
                    <img src="<?= htmlspecialchars($kit['imagen']) ?>" alt="<?= htmlspecialchars($kit['titulo']) ?>" class="w-full h-full object-cover">

                    <button type="button" onclick="toggleFavorito(this, <?= $idKit ?>); this.closest('article').remove();"
                        title="Quitar de guardados" aria-pressed="true"
                        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white shadow-md flex items-center justify-center hover:scale-105 transition">
                        <svg class="w-5 h-5 text-rose-500 fill-rose-500 transition" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>

                    <?php if ($ahorro > 0): ?>
                        <span class="absolute bottom-3 left-3 bg-[#10B981] text-white text-xs font-bold px-3 py-1 rounded-lg shadow-sm">
                            Ahorras <?= $ahorro ?>%
                        </span>
                    <?php endif; ?>

                    <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $disp ? 'bg-white/95 text-[#0F3D5E]' : 'bg-slate-900/85 text-white' ?>">
                        <span class="w-2 h-2 rounded-full <?= $disp ? 'bg-[#10B981]' : 'bg-white' ?>"></span><?= htmlspecialchars($kit['estado']) ?>
                    </span>
                </div>

                <div class="p-5 flex flex-col gap-1.5 flex-1">
                    <span class="text-xs font-semibold text-[#10B981] uppercase tracking-wide"><?= htmlspecialchars($kit['categoria']) ?></span>
                    <h3 class="text-lg font-bold text-[#0F3D5E] leading-snug"><?= htmlspecialchars($kit['titulo']) ?></h3>
                    <p class="text-sm text-slate-500">Por <?= htmlspecialchars($kit['propietario']) ?> • <?= htmlspecialchars($kit['facultad']) ?></p>
                    <div class="mt-auto pt-3 flex items-end justify-between">
                        <div>
                            <span class="text-xl font-extrabold text-[#0F3D5E]">S/ <?= number_format($sem, 0) ?></span><span class="text-sm text-slate-500">/sem</span>
                            <div class="text-xs text-slate-400 line-through">Nuevo: S/ <?= number_format($nuevo, 0) ?></div>
                        </div>
                        <a href="detalle.php?id=<?= $idKit ?>"
                           class="min-h-[44px] inline-flex items-center px-4 rounded-xl text-sm font-semibold transition <?= $disp ? 'bg-[#0F3D5E] text-white hover:bg-[#1E3A5F]' : 'bg-white text-[#0F3D5E] border border-[#0F3D5E] hover:bg-slate-50' ?>">
                            <?= $disp ? 'Reservar' : 'Ver detalle' ?>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>