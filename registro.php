<?php
require_once 'includes/datos.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $facultad = trim($_POST['facultad'] ?? 'Comunidad Universitaria');

    if (strlen($nombre) < 3) {
        $error = 'Por favor ingresa tu nombre y apellido.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || !str_ends_with(strtolower($correo), '.edu.pe')) {
        $error = 'Solo se permiten correos institucionales universitarios terminados en .edu.pe';
    } else {
        $partes = explode('@', strtolower($correo));
        $dominio = $partes[1];
        $siglasUni = strtoupper(explode('.', $dominio)[0]);

        $_SESSION['usuario'] = [
            'nombre' => ucwords($nombre),
            'correo' => $correo,
            'universidad' => $siglasUni,
            'facultad' => $siglasUni . ' • ' . $facultad
        ];
        header("Location: index.php");
        exit;
    }
}

$tituloPagina = "Crear Cuenta | PrestaPe";
include 'includes/header.php';
?>

<section class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-center mb-6">
            <span class="inline-block bg-[#D1FAE5] text-[#0F3D5E] text-xs font-bold px-3 py-1 rounded-full mb-3">
                Registro Estudiantil
            </span>
            <h1 class="text-2xl font-extrabold text-[#0F3D5E]">Crea tu cuenta en PrestaPe</h1>
            <p class="text-sm text-slate-500 mt-1">Regístrate con tu correo institucional (.edu.pe) en segundos.</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-700">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre y Apellido</label>
                <input type="text" name="nombre" required placeholder="Ej. Camila Paredes"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0F3D5E]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Correo Institucional</label>
                <input type="email" name="correo" required placeholder="nombre.apellido@uni.edu.pe"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0F3D5E]">
                <p class="text-[11px] text-slate-400 mt-1">Ejemplos: @unmsm.edu.pe, @uni.edu.pe, @pucp.edu.pe, @upc.edu.pe</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Facultad / Escuela</label>
                <select name="facultad" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-[#0F3D5E]">
                    <option value="Ing. de Sistemas e Informática">Ing. de Sistemas e Informática</option>
                    <option value="Ing. Electrónica y Eléctrica">Ing. Electrónica y Eléctrica</option>
                    <option value="Ing. Industrial / Mecánica">Ing. Industrial / Mecánica</option>
                    <option value="Química e Ing. Química">Química e Ing. Química</option>
                    <option value="Ciencias de la Salud / Medicina">Ciencias de la Salud / Medicina</option>
                    <option value="Arquitectura y Urbanismo">Arquitectura y Urbanismo</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Contraseña</label>
                <input type="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0F3D5E]">
            </div>

            <button type="submit" class="w-full bg-[#0F3D5E] text-white font-semibold py-3 rounded-xl hover:bg-[#1E3A5F] transition shadow-sm text-sm">
                Crear cuenta universitaria
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-5">
            ¿Ya tienes cuenta?
            <a href="login.php" class="font-semibold text-[#10B981] hover:underline">Inicia sesión</a>
        </p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>