<?php
require_once 'includes/datos.php';
$tituloPagina = "Detalle del Kit | PrestaPe UNMSM";
include 'includes/header.php';

// Obtiene el ID desde la URL (?id=1) o toma el primero por defecto
$idKit = (int)($_GET['id'] ?? 1);
$kitSeleccionado = $_SESSION['kits'][0];
foreach ($_SESSION['kits'] as $k) {
    if ($k['id'] === $idKit) {
        $kitSeleccionado = $k;
        break;
    }
}
?>

<section class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
    <a href="explorar.php" class="text-sm font-semibold text-[#0F3D5E] hover:underline">&larr; Volver al catálogo</a>

    <div class="mt-4 bg-white p-6 rounded-2xl border border-slate-200">
        <span class="text-xs font-semibold text-[#0F3D5E] bg-slate-100 px-2.5 py-1 rounded-md">
            <?= htmlspecialchars($kitSeleccionado['categoria']) ?>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F3D5E] mt-2">
            <?= htmlspecialchars($kitSeleccionado['titulo']) ?>
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Propietario: <?= htmlspecialchars($kitSeleccionado['propietario']) ?> • <?= htmlspecialchars($kitSeleccionado['facultad']) ?>
        </p>

        <div class="mt-6 p-6 bg-slate-50 rounded-xl border border-dashed border-slate-300 text-center text-slate-500 text-sm">
            Espacio asignado para: Comparación de ahorro (S/ <?= $kitSeleccionado['precio_semanal'] ?>/sem vs S/ <?= $kitSeleccionado['precio_nuevo'] ?> nuevo), checklist obligatorio de componentes y botón fijo de reserva.
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
