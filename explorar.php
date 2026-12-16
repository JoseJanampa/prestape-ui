<?php
require_once 'includes/datos.php';
$tituloPagina = "Explorar Kits | PrestaPe";
include 'includes/header.php';

$kits = (isset($_SESSION['kits']) && is_array($_SESSION['kits'])) ? $_SESSION['kits'] : [];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function norm($s) {
    $s = mb_strtolower((string)$s, 'UTF-8');
    return strtr($s, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
}
function grupo($cat) {
    $c = norm($cat);
    if (strpos($c, 'electr') === 0) return 'electronica';
    if (strpos($c, 'cienc') === 0)  return 'ciencias';
    return 'otros';
}

$filtros = ['todos' => 'Todos', 'electronica' => 'Electrónica', 'ciencias' => 'Ciencias', 'otros' => 'Mecánica/Otros'];
$conteo  = ['todos' => count($kits), 'electronica' => 0, 'ciencias' => 0, 'otros' => 0];
foreach ($kits as $k) { $conteo[grupo($k['categoria'] ?? '')]++; }
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Explorar kits académicos</h1>
    <p class="text-slate-600 mt-1 mb-6">Encuentra materiales verificados en la red universitaria.</p>

    <label for="ex-q" class="sr-only">Buscar kit por nombre, curso o universidad</label>
    <div class="relative">
        <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
        </svg>
        <input id="ex-q" type="search" autocomplete="off"
               placeholder="Busca por kit, curso o universidad: Arduino, UNI, PUCP…"
               class="w-full bg-white border border-slate-200 rounded-xl pl-12 pr-4 py-3.5 text-base focus:outline-none focus:ring-2 focus:ring-[#10B981] focus:border-[#10B981]">
    </div>

    <div class="flex gap-2 overflow-x-auto py-4" role="group" aria-label="Filtrar por categoría">
        <?php foreach ($filtros as $clave => $texto): ?>
            <button type="button" data-filtro="<?= e($clave) ?>" aria-pressed="<?= $clave === 'todos' ? 'true' : 'false' ?>"
                    class="shrink-0 min-h-[44px] px-4 rounded-full border border-slate-200 bg-white text-sm font-semibold text-slate-600 hover:border-[#0F3D5E] transition
                           aria-pressed:bg-[#0F3D5E] aria-pressed:text-white aria-pressed:border-[#0F3D5E]">
                <?= e($texto) ?> <span class="opacity-70 font-medium">(<?= (int)$conteo[$clave] ?>)</span>
            </button>
        <?php endforeach; ?>
    </div>

    <p id="ex-count" class="text-sm text-slate-500 mb-4" aria-live="polite"></p>

    <div id="ex-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($kits as $kit):
            $idKit    = (int)($kit['id'] ?? 0);
            $titulo   = $kit['titulo'] ?? 'Kit sin título';
            $cat      = $kit['categoria'] ?? 'Otros';
            $sem      = (float)($kit['precio_semanal'] ?? 0);
            $nuevo    = (float)($kit['precio_nuevo'] ?? 0);
            $ahorro   = $nuevo > 0 ? (int)round((1 - $sem / $nuevo) * 100) : 0;
            $estado   = $kit['estado'] ?? 'Disponible';
            $disp     = ($estado === 'Disponible');
            $esFav    = in_array($idKit, $_SESSION['favoritos'] ?? [], true);
            $esPropio = (isset($_SESSION['usuario']['nombre']) && mb_strtolower(trim($kit['propietario'] ?? '')) === mb_strtolower(trim($_SESSION['usuario']['nombre'])));
            $comps    = (isset($kit['componentes']) && is_array($kit['componentes'])) ? $kit['componentes'] : [];
            $texto    = norm($titulo . ' ' . $cat . ' ' . ($kit['facultad'] ?? '') . ' ' . ($kit['propietario'] ?? '') . ' ' . implode(' ', $comps));
        ?>
        <article class="ex-card bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col"
                 data-grupo="<?= e(grupo($cat)) ?>" data-texto="<?= e($texto) ?>">
            <div class="relative h-48 bg-slate-200">
                <?php if (!empty($kit['imagen'])): ?>
                    <img src="<?= e($kit['imagen']) ?>" alt="<?= e($titulo) ?>" loading="lazy" onerror="this.remove()" class="w-full h-full object-cover">
                <?php endif; ?>

                <button type="button" onclick="toggleFavorito(this, <?= $idKit ?>)"
                        aria-label="Guardar en favoritos" aria-pressed="<?= $esFav ? 'true' : 'false' ?>"
                        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white shadow-md flex items-center justify-center hover:scale-105 transition">
                    <svg class="w-5 h-5 transition <?= $esFav ? 'text-rose-500 fill-rose-500' : 'text-slate-600 fill-none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>

                <?php if ($ahorro > 0): ?>
                    <span class="absolute bottom-3 left-3 bg-[#10B981] text-white text-xs font-bold px-3 py-1 rounded-lg shadow-sm">Ahorras <?= $ahorro ?>%</span>
                <?php endif; ?>

                <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $disp ? 'bg-white/95 text-[#0F3D5E]' : 'bg-slate-900/85 text-white' ?>">
                    <span class="w-2 h-2 rounded-full <?= $disp ? 'bg-[#10B981]' : 'bg-white' ?>"></span><?= e($estado) ?>
                </span>
            </div>

            <div class="p-5 flex flex-col gap-1.5 flex-1">
                <span class="text-xs font-semibold text-[#10B981] uppercase tracking-wide"><?= e($cat) ?></span>
                <h3 class="text-lg font-bold text-[#0F3D5E] leading-snug"><?= e($titulo) ?></h3>
                <p class="text-sm text-slate-500">Por <?= e($kit['propietario'] ?? 'Anónimo') ?><?= !empty($kit['facultad']) ? ' • ' . e($kit['facultad']) : '' ?></p>
                <div class="mt-auto pt-3 flex items-end justify-between">
                    <div>
                        <span class="text-xl font-extrabold text-[#0F3D5E]">S/ <?= e(number_format($sem, 0)) ?></span><span class="text-sm text-slate-500">/sem</span>
                        <?php if ($nuevo > 0): ?><div class="text-xs text-slate-400 line-through">Nuevo: S/ <?= e(number_format($nuevo, 0)) ?></div><?php endif; ?>
                    </div>
                    <?php if ($esPropio): ?>
                        <a href="mis-alquileres.php?tab=publicados"
                           class="min-h-[44px] inline-flex items-center px-4 rounded-xl text-sm font-semibold bg-sky-50 text-[#0F3D5E] border border-sky-200 hover:bg-sky-100 transition">
                            Tu kit
                        </a>
                    <?php else: ?>
                        <a href="detalle.php?id=<?= $idKit ?>"
                           class="min-h-[44px] inline-flex items-center px-4 rounded-xl text-sm font-semibold transition <?= $disp ? 'bg-[#0F3D5E] text-white hover:bg-[#1E3A5F]' : 'bg-white text-[#0F3D5E] border border-[#0F3D5E] hover:bg-slate-50' ?>">
                            <?= $disp ? 'Reservar' : 'Ver detalle' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <div id="ex-empty" class="hidden text-center p-10 bg-white border border-dashed border-slate-300 rounded-2xl">
        <p class="font-bold text-[#0F3D5E]">No encontramos kits con esa búsqueda.</p>
        <p class="text-slate-500 text-sm mt-1">Prueba con otra palabra o quita el filtro de categoría.</p>
        <button type="button" id="ex-limpiar" class="mt-4 min-h-[44px] px-5 rounded-xl bg-[#0F3D5E] text-white text-sm font-semibold hover:bg-[#1E3A5F] transition">Limpiar filtros</button>
    </div>
</section>

<script>
(function () {
    var q = document.getElementById('ex-q'),
        cards = [].slice.call(document.querySelectorAll('.ex-card')),
        chips = [].slice.call(document.querySelectorAll('[data-filtro]')),
        count = document.getElementById('ex-count'),
        empty = document.getElementById('ex-empty'),
        filtro = 'todos';

    function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }

    function aplicar() {
        var t = norm(q.value.trim()), visibles = 0;
        cards.forEach(function (c) {
            var ok = (filtro === 'todos' || c.dataset.grupo === filtro) && (!t || c.dataset.texto.indexOf(t) !== -1);
            c.style.display = ok ? '' : 'none';
            if (ok) visibles++;
        });
        count.textContent = visibles + (visibles === 1 ? ' kit encontrado' : ' kits encontrados');
        empty.classList.toggle('hidden', visibles !== 0 || cards.length === 0);
    }
    function elegir(f) {
        filtro = f;
        chips.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.filtro === f ? 'true' : 'false'); });
        aplicar();
    }
    q.addEventListener('input', aplicar);
    chips.forEach(function (b) { b.addEventListener('click', function () { elegir(b.dataset.filtro); }); });
    document.getElementById('ex-limpiar').addEventListener('click', function () { q.value = ''; elegir('todos'); q.focus(); });
    aplicar();
})();
</script>

<?php include 'includes/footer.php'; ?>