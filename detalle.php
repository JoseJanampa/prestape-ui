<?php
require_once 'includes/datos.php';
$tituloPagina = "Detalle del Kit | PrestaPe UNMSM";

// ---------- 1. Obtener el kit por ?id= ----------
$idKit = (int)($_GET['id'] ?? 1);
$indiceKit = 0;
$kitSeleccionado = $_SESSION['kits'][0];
foreach ($_SESSION['kits'] as $i => $k) {
    if ((int)$k['id'] === $idKit) {
        $kitSeleccionado = $k;
        $indiceKit = $i;
        break;
    }
}

// ---------- 2. Componentes del kit ----------
// Si el kit trae su propia lista ('componentes', ej. desde publicar.php) se usa esa;
// si no, se usa una lista por defecto según la categoría.
$componentesPorCategoria = [
    'Electrónica' => ['Placa Arduino Uno R3', 'Cable USB tipo B', 'Protoboard', 'Cables jumper', 'Sensor ultrasónico', 'LEDs y resistencias', 'Caja organizadora'],
    'Ciencias' => ['Matraces Erlenmeyer', 'Tubos de ensayo con gradilla', 'Pipetas graduadas', 'Vasos de precipitados', 'Soporte universal', 'Guía de prácticas'],
    'Mecánica/Otros' => ['Escuadras (45° y 60°)', 'Escalímetro', 'Compás de precisión', 'Transportador', 'Portaminas', 'Estuche'],
];
$componentes = $kitSeleccionado['componentes']
    ?? $componentesPorCategoria[$kitSeleccionado['categoria']]
    ?? ['Kit completo según descripción'];

// ---------- 3. Cálculo de ahorro ----------
$precioSemanal = (float)$kitSeleccionado['precio_semanal'];
$precioNuevo   = (float)$kitSeleccionado['precio_nuevo'];
$ahorroSoles   = $precioNuevo - $precioSemanal;
$ahorroPct     = calcularAhorro($precioSemanal, $precioNuevo);
$anchoAlquiler = $precioNuevo > 0 ? max(8, round(($precioSemanal / $precioNuevo) * 100)) : 100;
$disponible    = ($kitSeleccionado['estado'] === 'Disponible');

// ---------- 4. Confirmar reserva (POST) ----------
$mensaje = '';
$tipoMensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit;
    }
    $marcados = $_POST['componentes'] ?? [];
    if (!$disponible) {
        $mensaje = "Este kit ya no está disponible.";
        $tipoMensaje = 'error';
    } elseif (count($marcados) !== count($componentes)) {
        $mensaje = "Debes verificar todos los componentes antes de reservar.";
        $tipoMensaje = 'error';
    } else {
        $_SESSION['alquileres'][] = [
            'kit_id' => $kitSeleccionado['id'],
            'titulo' => $kitSeleccionado['titulo'],
            'precio_semanal' => $precioSemanal,
            'propietario' => $kitSeleccionado['propietario'],
            'fecha' => date('d/m/Y'),
            'estado' => 'Reservado',
        ];
        $_SESSION['kits'][$indiceKit]['estado'] = 'Alquilado';
        $kitSeleccionado['estado'] = 'Alquilado';
        $disponible = false;
        $mensaje = "¡Reserva confirmada! Coordina la entrega con " . $kitSeleccionado['propietario'] . ".";
        $tipoMensaje = 'ok';
    }
}

include 'includes/header.php';
?>

<section class="max-w-4xl mx-auto px-4 sm:px-6 py-8 pb-32">
    <a href="explorar.php" class="text-sm font-semibold text-[#0F3D5E] hover:underline">&larr; Volver al catálogo</a>

    <?php if ($mensaje): ?>
        <div class="mt-4 p-4 rounded-xl text-sm font-semibold <?= $tipoMensaje === 'ok' ? 'bg-[#D1FAE5] text-[#065F46]' : 'bg-red-50 text-red-700' ?>">
            <?= htmlspecialchars($mensaje) ?>
            <?php if ($tipoMensaje === 'ok'): ?>
                <a href="mis-alquileres.php" class="underline ml-1">Ver mis alquileres</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Información del kit -->
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <img src="<?= htmlspecialchars($kitSeleccionado['imagen']) ?>" alt="<?= htmlspecialchars($kitSeleccionado['titulo']) ?>" class="w-full h-48 sm:h-64 object-cover">
        <div class="p-6">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-[#0F3D5E] bg-slate-100 px-2.5 py-1 rounded-md">
                    <?= htmlspecialchars($kitSeleccionado['categoria']) ?>
                </span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-md <?= $disponible ? 'bg-[#D1FAE5] text-[#065F46]' : 'bg-amber-100 text-amber-800' ?>">
                    <?= htmlspecialchars($kitSeleccionado['estado']) ?>
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F3D5E] mt-2">
                <?= htmlspecialchars($kitSeleccionado['titulo']) ?>
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Propietario: <?= htmlspecialchars($kitSeleccionado['propietario']) ?> • <?= htmlspecialchars($kitSeleccionado['facultad']) ?>
            </p>
        </div>
    </div>

    <!-- Comparación de ahorro -->
    <div class="mt-6 bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="text-lg font-bold text-[#0F3D5E]">Compara y ahorra</h2>

        <div class="mt-4 space-y-4">
            <div>
                <div class="flex justify-between text-sm font-medium text-slate-600">
                    <span>Comprar nuevo</span>
                    <span>S/ <?= number_format($precioNuevo, 2) ?></span>
                </div>
                <div class="mt-1 h-4 bg-slate-200 rounded-full"><div class="h-4 bg-slate-400 rounded-full" style="width:100%"></div></div>
            </div>
            <div>
                <div class="flex justify-between text-sm font-semibold text-[#0F3D5E]">
                    <span>Alquilar por semana</span>
                    <span>S/ <?= number_format($precioSemanal, 2) ?></span>
                </div>
                <div class="mt-1 h-4 bg-slate-200 rounded-full"><div class="h-4 bg-[#10B981] rounded-full" style="width:<?= $anchoAlquiler ?>%"></div></div>
            </div>
        </div>

        <p class="mt-5 text-center text-xl sm:text-2xl font-extrabold text-[#10B981]">
            Ahorras S/ <?= number_format($ahorroSoles, 2) ?> (<?= $ahorroPct ?>%)
        </p>
    </div>

    <!-- Checklist obligatorio -->
    <form method="post" action="detalle.php?id=<?= (int)$kitSeleccionado['id'] ?>" id="form-reserva" class="mt-6 bg-white p-6 rounded-2xl border border-slate-200">
        <h2 class="text-lg font-bold text-[#0F3D5E]">Checklist de componentes</h2>
        <p class="text-sm text-slate-500 mt-1">Verifica cada pieza al recibir el kit. Debes marcar todas para confirmar la reserva.</p>

        <div class="mt-4 space-y-2">
            <?php foreach ($componentes as $i => $c): ?>
                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer min-h-[48px]">
                    <input type="checkbox" name="componentes[]" value="<?= $i ?>" class="chk-comp w-5 h-5 accent-[#10B981]" <?= $disponible ? '' : 'disabled' ?>>
                    <span class="text-sm font-medium text-slate-700"><?= htmlspecialchars($c) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <p id="progreso" class="mt-3 text-xs font-semibold text-slate-500">0 de <?= count($componentes) ?> componentes verificados</p>
    </form>
</section>

<!-- Barra fija inferior (zona del pulgar) -->
<div class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
        <div>
            <p class="text-xs text-slate-500">Alquiler semanal</p>
            <p class="text-xl font-extrabold text-[#0F3D5E]">S/ <?= number_format($precioSemanal, 2) ?></p>
        </div>
        <button type="submit" form="form-reserva" id="btn-reservar" disabled
            class="flex-1 sm:flex-none sm:px-10 min-h-[48px] bg-[#0F3D5E] text-white font-semibold rounded-xl transition hover:bg-[#1E3A5F] disabled:bg-slate-300 disabled:cursor-not-allowed">
            <?= $disponible ? 'Confirmar reserva' : 'No disponible' ?>
        </button>
    </div>
</div>

<script>
    const checks = document.querySelectorAll('.chk-comp');
    const boton = document.getElementById('btn-reservar');
    const progreso = document.getElementById('progreso');
    const disponible = <?= $disponible ? 'true' : 'false' ?>;

    function actualizar() {
        const marcados = document.querySelectorAll('.chk-comp:checked').length;
        progreso.textContent = marcados + ' de ' + checks.length + ' componentes verificados';
        boton.disabled = !disponible || marcados !== checks.length;
    }
    checks.forEach(c => c.addEventListener('change', actualizar));
    actualizar();
</script>

<?php include 'includes/footer.php'; ?>
