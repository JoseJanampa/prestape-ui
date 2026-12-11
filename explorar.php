<?php
require_once 'includes/datos.php';
$tituloPagina = "Explorar Kits | PrestaPe UNMSM";
include 'includes/header.php';
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Explorar kits académicos</h1>
    <p class="text-slate-600 mt-1 mb-6">Encuentra materiales verificados dentro de Ciudad Universitaria.</p>

    <div class="p-8 bg-white rounded-2xl border border-dashed border-slate-300 text-center text-slate-500 text-sm">
        Espacio asignado para: Buscador en tiempo real, filtros por categoría (Todos, Electrónica, Ciencias, Mecánica/Otros) y cuadrícula de tarjetas desde $_SESSION['kits'].
    </div>
</section>

<?php include 'includes/footer.php'; ?>