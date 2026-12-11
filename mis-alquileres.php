<?php
require_once 'includes/datos.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$tituloPagina = "Mis Alquileres | PrestaPe UNMSM";
include 'includes/header.php';
?>

<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10">
    <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Panel de Gestión Estudiantil</h1>
    <p class="text-slate-600 mt-1">
        Estudiante: <strong><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></strong>
    </p>

    <div class="mt-6 p-8 bg-white rounded-2xl border border-dashed border-slate-300 text-center text-slate-500 text-sm">
        Espacio asignado para las pestañas: "Kits que he alquilado" y "Mis kits publicados" con estados de entrega y devolución.
    </div>
</section>

<?php include 'includes/footer.php'; ?>