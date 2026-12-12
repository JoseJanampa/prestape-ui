<?php
require_once 'includes/datos.php';

// Si no está logueado, redirigir al login institucional
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php?aviso=publicar");
    exit;
}

$tituloPagina = "Publicar Kit | PrestaPe UNMSM";

$errores = [];
$kitPublicado = null;

// Valores por defecto para repoblar el formulario si hay error
$form = [
    "titulo" => "",
    "categoria" => "Electrónica",
    "precio_semanal" => "",
    "precio_nuevo" => "",
    "imagen" => "",
    "componentes_texto" => ""
];

$imagenesPorCategoria = [
    "Electrónica" => "https://images.unsplash.com/photo-1553406830-ef2513450d76?auto=format&fit=crop&w=800&q=80",
    "Ciencias" => "https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80",
    "Mecánica/Otros" => "https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80"
];

$categoriasValidas = ["Electrónica", "Ciencias", "Mecánica/Otros"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form["titulo"] = trim($_POST['titulo'] ?? '');
    $form["categoria"] = trim($_POST['categoria'] ?? 'Electrónica');
    $form["precio_semanal"] = trim($_POST['precio_semanal'] ?? '');
    $form["precio_nuevo"] = trim($_POST['precio_nuevo'] ?? '');
    $form["imagen"] = trim($_POST['imagen'] ?? '');
    $form["componentes_texto"] = trim($_POST['componentes_texto'] ?? '');

    if ($form["titulo"] === '') {
        $errores[] = "El nombre o título del kit es obligatorio.";
    }

    if (!in_array($form["categoria"], $categoriasValidas, true)) {
        $errores[] = "Selecciona una categoría válida.";
    }

    if (!is_numeric($form["precio_semanal"]) || (float)$form["precio_semanal"] <= 0) {
        $errores[] = "Ingresa un precio semanal válido mayor a 0.";
    }

    if (!is_numeric($form["precio_nuevo"]) || (float)$form["precio_nuevo"] <= 0) {
        $errores[] = "Ingresa un precio referencial nuevo válido mayor a 0.";
    }

    // Separar componentes por salto de línea y limpiar vacíos
    $lineasComponentes = preg_split('/\r\n|\r|\n/', $form["componentes_texto"]);
    $componentes = array_values(array_filter(array_map('trim', $lineasComponentes), function ($item) {
        return $item !== '';
    }));

    if (count($componentes) === 0) {
        $errores[] = "Agrega al menos un componente para el kit (uno por línea).";
    }

    if ($form["imagen"] !== '' && !filter_var($form["imagen"], FILTER_VALIDATE_URL)) {
        $errores[] = "La URL de la imagen no es válida.";
    }

    if (empty($errores)) {
        if (!isset($_SESSION['kits']) || !is_array($_SESSION['kits'])) {
            $_SESSION['kits'] = [];
        }

        $maxId = 0;
        foreach ($_SESSION['kits'] as $kitExistente) {
            if (isset($kitExistente['id']) && (int)$kitExistente['id'] > $maxId) {
                $maxId = (int)$kitExistente['id'];
            }
        }

        $imagenFinal = $form["imagen"] !== ''
            ? $form["imagen"]
            : ($imagenesPorCategoria[$form["categoria"]] ?? $imagenesPorCategoria["Electrónica"]);

        $nuevoKit = [
            "id" => $maxId + 1,
            "titulo" => $form["titulo"],
            "categoria" => $form["categoria"],
            "precio_semanal" => (float)$form["precio_semanal"],
            "precio_nuevo" => (float)$form["precio_nuevo"],
            "estado" => "Disponible",
            "propietario" => $_SESSION['usuario']['nombre'] ?? 'Estudiante UNMSM',
            "facultad" => $_SESSION['usuario']['facultad'] ?? 'UNMSM',
            "imagen" => $imagenFinal,
            "componentes" => $componentes
        ];

        $_SESSION['kits'][] = $nuevoKit;
        $kitPublicado = $nuevoKit;

        // Limpiar formulario tras registrar con éxito
        $form = [
            "titulo" => "",
            "categoria" => "Electrónica",
            "precio_semanal" => "",
            "precio_nuevo" => "",
            "imagen" => "",
            "componentes_texto" => ""
        ];
    }
}

include 'includes/header.php';
?>

<section class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="mb-6">
        <span class="inline-block bg-[#D1FAE5] text-[#0F3D5E] text-xs font-bold px-3 py-1 rounded-full mb-2">
            Comunidad Verificada • <?= htmlspecialchars($_SESSION['usuario']['facultad'] ?? 'UNMSM') ?>
        </span>
        <h1 class="text-3xl font-extrabold text-[#0F3D5E]">Publica tu kit académico</h1>
        <p class="text-slate-600 mt-1">
            Hola, <strong><?= htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Estudiante') ?></strong>. Completa los datos y la lista de componentes para registrar tu kit.
        </p>
    </div>

    <?php if ($kitPublicado !== null): ?>
        <div class="mb-6 p-5 bg-[#D1FAE5] border border-emerald-300 text-[#0F3D5E] rounded-2xl">
            <p class="font-bold text-base">¡Kit publicado con éxito!</p>
            <p class="text-sm mt-1">
                Se registró <strong><?= htmlspecialchars($kitPublicado['titulo']) ?></strong> (<?= htmlspecialchars($kitPublicado['categoria']) ?>) en la sesión actual con <?= count($kitPublicado['componentes']) ?> componente(s).
            </p>
            <ul class="list-disc list-inside text-sm mt-2 space-y-0.5">
                <?php foreach ($kitPublicado['componentes'] as $comp): ?>
                    <li><?= htmlspecialchars($comp) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="mt-4 flex flex-wrap gap-3 text-sm font-semibold">
                <a href="explorar.php" class="px-4 py-2 rounded-xl bg-[#0F3D5E] text-white hover:opacity-95">
                    Ver en Explorar
                </a>
                <a href="publicar.php" class="px-4 py-2 rounded-xl bg-white text-[#0F3D5E] border border-emerald-400">
                    Publicar otro kit
                </a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl">
            <p class="font-bold text-sm mb-1">Revisa los siguientes campos:</p>
            <ul class="list-disc list-inside text-sm space-y-0.5">
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="publicar.php" class="p-6 sm:p-8 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-5">
        <div>
            <label for="titulo" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                Nombre del kit *
            </label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                required
                value="<?= htmlspecialchars($form['titulo']) ?>"
                placeholder="Ej. Kit ESP32 + Protoboard + Cables"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="categoria" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                    Categoría *
                </label>
                <select
                    id="categoria"
                    name="categoria"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
                >
                    <?php foreach ($categoriasValidas as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= $form['categoria'] === $cat ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="precio_semanal" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                    Alquiler semanal (S/) *
                </label>
                <input
                    type="number"
                    step="0.5"
                    min="0.5"
                    id="precio_semanal"
                    name="precio_semanal"
                    required
                    value="<?= htmlspecialchars($form['precio_semanal']) ?>"
                    placeholder="Ej. 18"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
                >
            </div>

            <div>
                <label for="precio_nuevo" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                    Precio nuevo (S/) *
                </label>
                <input
                    type="number"
                    step="0.5"
                    min="0.5"
                    id="precio_nuevo"
                    name="precio_nuevo"
                    required
                    value="<?= htmlspecialchars($form['precio_nuevo']) ?>"
                    placeholder="Ej. 75"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
                >
            </div>
        </div>

        <div>
            <label for="componentes_texto" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                Lista de componentes (uno por línea) *
            </label>
            <textarea
                id="componentes_texto"
                name="componentes_texto"
                rows="4"
                required
                placeholder="Ej.&#10;1x Placa ESP32&#10;1x Protoboard 830 puntos&#10;20x Cables jumper macho-macho"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
            ><?= htmlspecialchars($form['componentes_texto']) ?></textarea>
        </div>

        <div>
            <label for="imagen" class="block text-sm font-semibold text-[#0F3D5E] mb-1">
                URL de imagen (opcional)
            </label>
            <input
                type="url"
                id="imagen"
                name="imagen"
                value="<?= htmlspecialchars($form['imagen']) ?>"
                placeholder="Si lo dejas vacío, se asignará una imagen según la categoría"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0F3D5E]"
            >
        </div>

        <div class="pt-2 flex justify-end">
            <button
                type="submit"
                class="px-6 py-3 rounded-xl bg-[#0F3D5E] text-white font-bold hover:opacity-95 transition cursor-pointer"
            >
                Publicar kit
            </button>
        </div>
    </form>
</section>

<?php include 'includes/footer.php'; ?>