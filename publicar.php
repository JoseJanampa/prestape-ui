<?php
require_once 'includes/datos.php';

// Si no está logueado, redirigir al login institucional
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php?aviso=publicar");
    exit;
}

$tituloPagina = "Publicar Kit | PrestaPe UNMSM";
include 'includes/header.php';
?>

<section class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="mb-6">
        <span class="inline-block bg-[#D1FAE5] text-[#0F3D5E] text-xs font-bold px-3 py-1 rounded-full mb-2">
            Comunidad Verificada • <?= htmlspecialchars($_SESSION['usuario']['facultad']) ?>
        </span>
        <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Publica tu kit académico</h1>
        <p class="text-slate-600 mt-1">
            Hola, <strong><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></strong>. Aquí irá el formulario para registrar tu kit.
        </p>
    </div>

    <div class="p-8 bg-white rounded-2xl border border-dashed border-slate-300 text-center text-slate-500">
        Vista protegida: solo visible para estudiantes logueados (@unmsm.edu.pe). Lista para que el equipo maquete el formulario.
    </div>
</section>

<?php include 'includes/footer.php'; ?>