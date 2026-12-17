<?php
$tituloPagina = "PrestaPe | Alquila kits de laboratorio entre universitarios";
include 'includes/header.php';
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-14 md:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 bg-[#D1FAE5] text-[#0F3D5E] text-xs font-semibold px-3.5 py-1.5 rounded-full mb-5">
                <span>📍 Campus Universitarios del Perú • Comunidad Verificada</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#0F3D5E] leading-tight">
                Tu próximo proyecto empieza aquí.
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-slate-600 leading-relaxed">
                Alquila kits de laboratorio a estudiantes como tú. <strong class="text-slate-900 font-semibold">Aprende más, gasta menos.</strong>
            </p>
            <div class="mt-7 flex flex-col sm:flex-row gap-3.5">
                <a href="explorar.php" class="bg-[#0F3D5E] text-white text-center font-semibold px-6 py-3.5 rounded-xl hover:bg-[#1E3A5F] transition shadow-sm">
                    Explorar kits disponibles
                </a>
                <?php if (!isset($_SESSION['usuario'])): ?>
                    <a href="login.php" class="bg-white text-[#0F3D5E] text-center font-semibold px-6 py-3.5 rounded-xl border border-slate-300 hover:bg-slate-50 transition">
                        Ingresar con correo institucional (.edu.pe)
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="relative rounded-xl overflow-hidden h-56 bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1553406830-ef2513450d76?auto=format&fit=crop&w=800&q=80" alt="Kit Arduino Universitario" class="w-full h-full object-cover">
                    <span class="absolute bottom-3 left-3 bg-[#10B981] text-white text-xs font-bold px-3 py-1 rounded-lg shadow">
                        Ahorras 68% vs. nuevo
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">UNMSM • Entrega en campus</p>
                        <h2 class="font-bold text-slate-900">Kit Completo Arduino Uno R3</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-extrabold text-[#0F3D5E]">S/ 25<span class="text-xs font-normal text-slate-500">/sem</span></span>
                        <span class="block text-[11px] text-slate-400 line-through">Nuevo: S/ 80</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-14">
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <span class="inline-block bg-slate-100 text-[#0F3D5E] font-bold text-xs px-2.5 py-1 rounded-md mb-2">01 • Aprende haciendo</span>
            <h3 class="font-bold text-slate-900">Equipos completos listos</h3>
            <p class="text-sm text-slate-600 mt-1">Accede rápido a kits verificados por piezas para tus prácticas de laboratorio.</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <span class="inline-block bg-[#D1FAE5] text-[#0F3D5E] font-bold text-xs px-2.5 py-1 rounded-md mb-2">02 • Cuida tu bolsillo</span>
            <h3 class="font-bold text-slate-900">Ahorro promedio del 68%</h3>
            <p class="text-sm text-slate-600 mt-1">No compres componentes caros que usarás solo unas semanas del ciclo.</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <span class="inline-block bg-slate-100 text-[#0F3D5E] font-bold text-xs px-2.5 py-1 rounded-md mb-2">03 • Red interuniversitaria</span>
            <h3 class="font-bold text-slate-900">Entregas seguras en campus</h3>
            <p class="text-sm text-slate-600 mt-1">Comunidad verificada con correo institucional (.edu.pe) y puntos de encuentro seguros.</p>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-[#0F3D5E]">Kits disponibles en la red universitaria</h2>
        <a href="explorar.php" class="text-sm font-semibold text-[#0F3D5E] hover:underline">Ver todos &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach (array_slice($_SESSION['kits'], 0, 6) as $kit): 
            $idKit      = (int)$kit['id'];
            $ahorro     = calcularAhorro($kit['precio_semanal'], $kit['precio_nuevo']);
            $disponible = $kit['estado'] === 'Disponible';
            $esFav      = in_array($idKit, $_SESSION['favoritos'] ?? [], true);
            $esPropio   = (isset($_SESSION['usuario']['nombre']) && mb_strtolower(trim($kit['propietario'] ?? '')) === mb_strtolower(trim($_SESSION['usuario']['nombre'])));
        ?>
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="relative h-48 bg-slate-100">
                        <img src="<?= htmlspecialchars($kit['imagen']) ?>" alt="<?= htmlspecialchars($kit['titulo']) ?>" class="w-full h-full object-cover">

                        <button type="button" onclick="toggleFavorito(this, <?= $idKit ?>)"
                                aria-label="Guardar en favoritos" aria-pressed="<?= $esFav ? 'true' : 'false' ?>"
                                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white shadow-md flex items-center justify-center hover:scale-105 transition">
                            <svg class="w-5 h-5 transition <?= $esFav ? 'text-rose-500 fill-rose-500' : 'text-slate-600 fill-none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>

                        <?php if ($ahorro > 0): ?>
                            <span class="absolute bottom-3 left-3 bg-[#10B981] text-white text-xs font-bold px-3 py-1 rounded-lg shadow-sm">
                                Ahorras <?= $ahorro ?>%
                            </span>
                        <?php endif; ?>

                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $disponible ? 'bg-white/95 text-[#0F3D5E]' : 'bg-slate-900/85 text-white' ?>">
                            <span class="w-2 h-2 rounded-full <?= $disponible ? 'bg-[#10B981]' : 'bg-white' ?>"></span><?= htmlspecialchars($kit['estado']) ?>
                        </span>
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-semibold text-[#0F3D5E] bg-slate-100 px-2.5 py-1 rounded-md">
                            <?= htmlspecialchars($kit['categoria']) ?>
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-2.5 leading-snug"><?= htmlspecialchars($kit['titulo']) ?></h3>
                        <p class="text-xs text-slate-500 mt-1">Por <?= htmlspecialchars($kit['propietario']) ?> • <?= htmlspecialchars($kit['facultad']) ?></p>
                    </div>
                </div>

                <div class="px-5 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-lg font-extrabold text-[#0F3D5E]">S/ <?= htmlspecialchars($kit['precio_semanal']) ?><span class="text-xs font-normal text-slate-500">/sem</span></span>
                        <span class="block text-[11px] text-slate-400">Nuevo: S/ <?= htmlspecialchars($kit['precio_nuevo']) ?></span>
                    </div>
                    <?php if ($esPropio): ?>
                        <a href="mis-alquileres.php?tab=publicados" class="text-sm font-semibold px-4 py-2 rounded-xl bg-sky-50 text-[#0F3D5E] border border-sky-200 hover:bg-sky-100 transition">
                            Tu kit
                        </a>
                    <?php else: ?>
                        <a href="detalle.php?id=<?= $idKit ?>" class="text-sm font-semibold px-4 py-2 rounded-xl transition <?= $disponible ? 'bg-[#0F3D5E] text-white hover:bg-[#1E3A5F]' : 'bg-slate-200 text-slate-600' ?>">
                            <?= $disponible ? 'Reservar' : 'Ver detalle' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>