<?php
require_once 'includes/datos.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$nombreUsuario = $_SESSION['usuario']['nombre'];

if (!isset($_SESSION['alquileres'])) {
    $_SESSION['alquileres'] = [
        [
            "id_reserva" => "RES-101",
            "kit_id" => 3,
            "titulo" => "Set de Dibujo Técnico, Escalímetro y Tablero",
            "categoria" => "Mecánica/Otros",
            "propietario" => "Diego Huamán",
            "telefono" => "987654321",
            "facultad" => "UNI • Ing. Industrial",
            "precio_semanal" => 15,
            "fecha_inicio" => "10/12/2026",
            "fecha_fin" => "17/12/2026",
            "punto_entrega" => "Campus UNI - Puerta 3",
            "estado_alquiler" => "En uso",
            "imagen" => $_SESSION['kits'][2]['imagen'] ?? ''
        ],
        [
            "id_reserva" => "RES-098",
            "kit_id" => 1,
            "titulo" => "Kit Completo Arduino Uno R3 + 22 Sensores",
            "categoria" => "Electrónica",
            "propietario" => "Carlos Mendoza",
            "telefono" => "987654321",
            "facultad" => "UNMSM • FISI",
            "precio_semanal" => 25,
            "fecha_inicio" => "01/12/2026",
            "fecha_fin" => "08/12/2026",
            "punto_entrega" => "Biblioteca Central Pedro Zulen",
            "estado_alquiler" => "Devuelto",
            "imagen" => $_SESSION['kits'][0]['imagen'] ?? ''
        ]
    ];
}

$mensajeAlerta = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion_alquiler'], $_POST['index_alquiler'])) {
        $idx = (int)$_POST['index_alquiler'];
        if (isset($_SESSION['alquileres'][$idx])) {
            if ($_POST['accion_alquiler'] === 'confirmar_recepcion') {
                $_SESSION['alquileres'][$idx]['estado_alquiler'] = 'En uso';
                $_SESSION['alquileres'][$idx]['estado'] = 'En uso';
                $mensajeAlerta = "Recepción confirmada. El kit ahora figura como En uso.";
            } elseif ($_POST['accion_alquiler'] === 'devolver_kit') {
                $_SESSION['alquileres'][$idx]['estado_alquiler'] = 'Devuelto';
                $_SESSION['alquileres'][$idx]['estado'] = 'Devuelto';
                $kitDevueltoId = (int)($_SESSION['alquileres'][$idx]['kit_id'] ?? 0);
                foreach ($_SESSION['kits'] as &$k) {
                    if ((int)$k['id'] === $kitDevueltoId) {
                        $k['estado'] = 'Disponible';
                        break;
                    }
                }
                unset($k);
                $mensajeAlerta = "Devolución registrada con éxito. El kit vuelve a estar disponible en el catálogo.";
            }
        }
    }

    if (isset($_POST['accion_publicado'], $_POST['kit_id'])) {
        $kitId = (int)$_POST['kit_id'];
        foreach ($_SESSION['kits'] as &$k) {
            if ((int)$k['id'] === $kitId) {
                $k['estado'] = ($_POST['accion_publicado'] === 'marcar_disponible') ? 'Disponible' : 'Alquilado';
                $mensajeAlerta = "Estado de tu kit actualizado a: " . $k['estado'];
                break;
            }
        }
        unset($k);
    }
}

$misPublicados = array_filter($_SESSION['kits'], function ($kit) use ($nombreUsuario) {
    return mb_strtolower(trim($kit['propietario'])) === mb_strtolower(trim($nombreUsuario));
});

if (empty($misPublicados) && !empty($_SESSION['kits'])) {
    $misPublicados = [$_SESSION['kits'][0]];
}

$tabActiva = $_GET['tab'] ?? 'alquilados';
$tituloPagina = "Mis Alquileres | PrestaPe";
include 'includes/header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#10B981] bg-[#D1FAE5] px-3 py-1 rounded-full mb-2">
                Cuenta Institucional Verificada
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F3D5E]">Panel de Gestión Estudiantil</h1>
            <p class="text-slate-600 text-sm mt-1">
                Estudiante: <strong><?= htmlspecialchars($nombreUsuario) ?></strong>
            </p>
        </div>

        <div class="flex gap-2">
            <a href="explorar.php" class="text-xs sm:text-sm font-semibold border border-slate-300 bg-white text-slate-700 px-4 py-2.5 rounded-xl hover:bg-slate-50 transition">
                Explorar catálogo
            </a>
            <a href="publicar.php" class="text-xs sm:text-sm font-semibold bg-[#10B981] text-white px-4 py-2.5 rounded-xl hover:bg-emerald-600 transition shadow-sm">
                + Nuevo Kit
            </a>
        </div>
    </div>

    <?php if ($mensajeAlerta): ?>
        <div class="mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
            <span><?= htmlspecialchars($mensajeAlerta) ?></span>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold px-2">&times;</button>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Kits alquilados</p>
            <p class="text-2xl font-extrabold text-[#0F3D5E] mt-1"><?= count($_SESSION['alquileres']) ?></p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Mis kits publicados</p>
            <p class="text-2xl font-extrabold text-[#10B981] mt-1"><?= count($misPublicados) ?></p>
        </div>
        <div class="col-span-2 sm:col-span-1 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Reputación Universitaria</p>
            <p class="text-2xl font-extrabold text-amber-500 mt-1">4.9 / 5 <span class="text-xs font-normal text-slate-400">(12 entregas)</span></p>
        </div>
    </div>

    <div class="mt-8 border-b border-slate-200 flex gap-2 sm:gap-6 overflow-x-auto">
        <button type="button" onclick="cambiarTab('alquilados')" id="btn-tab-alquilados"
            class="pb-3 px-2 text-sm font-bold border-b-2 transition whitespace-nowrap <?= $tabActiva === 'alquilados' ? 'border-[#0F3D5E] text-[#0F3D5E]' : 'border-transparent text-slate-500 hover:text-slate-700' ?>">
            Kits que he alquilado (<?= count($_SESSION['alquileres']) ?>)
        </button>
        <button type="button" onclick="cambiarTab('publicados')" id="btn-tab-publicados"
            class="pb-3 px-2 text-sm font-bold border-b-2 transition whitespace-nowrap <?= $tabActiva === 'publicados' ? 'border-[#0F3D5E] text-[#0F3D5E]' : 'border-transparent text-slate-500 hover:text-slate-700' ?>">
            Mis kits publicados (<?= count($misPublicados) ?>)
        </button>
    </div>

    <div id="panel-alquilados" class="mt-6 space-y-4 <?= $tabActiva === 'alquilados' ? '' : 'hidden' ?>">
        <?php foreach ($_SESSION['alquileres'] as $idx => $alq): ?>
            <?php
                $kitInfo = null;
                foreach ($_SESSION['kits'] as $k) {
                    if ((int)$k['id'] === (int)($alq['kit_id'] ?? 0)) {
                        $kitInfo = $k;
                        break;
                    }
                }
                $estado = $alq['estado_alquiler'] ?? $alq['estado'] ?? 'Pendiente entrega';
                if ($estado === 'Reservado') {
                    $estado = 'Pendiente entrega';
                }
                $idReserva    = $alq['id_reserva'] ?? ('RES-' . (102 + $idx));
                $fotoKit      = !empty($alq['imagen']) ? $alq['imagen'] : ($kitInfo['imagen'] ?? '');
                $facultad     = $alq['facultad'] ?? ($kitInfo['facultad'] ?? 'Comunidad .edu.pe');
                $fechaInicio  = $alq['fecha_inicio'] ?? ($alq['fecha'] ?? date('d/m/Y'));
                $fechaFin     = $alq['fecha_fin'] ?? date('d/m/Y', strtotime('+7 days'));
                $puntoEntrega = $alq['punto_entrega'] ?? 'Campus Universitario (Punto acordado)';
                $propietario  = $alq['propietario'] ?? 'Estudiante Verificado';
                $tituloKit    = $alq['titulo'] ?? 'Kit';
                $telWhatsapp  = preg_replace('/\D/', '', $alq['telefono'] ?? ($kitInfo['telefono'] ?? '987654321'));

                $badgeColor = $estado === 'En uso'
                    ? 'bg-blue-100 text-blue-800 border-blue-200'
                    : ($estado === 'Devuelto'
                        ? 'bg-slate-100 text-slate-600 border-slate-200'
                        : 'bg-amber-100 text-amber-800 border-amber-200');

                $textoWa = urlencode("Hola " . $propietario . ", reservé tu kit \"" . $tituloKit . "\" en PrestaPe (" . $idReserva . "). ¿Coordinamos la entrega en " . $puntoEntrega . "?");
            ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row gap-4 sm:items-center justify-between">
                <div class="flex flex-col sm:flex-row gap-4 sm:items-center">
                    <img src="<?= htmlspecialchars($fotoKit) ?>" alt="Kit" class="w-full sm:w-28 h-40 sm:h-24 object-cover rounded-xl bg-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full border <?= $badgeColor ?>">
                                <?= htmlspecialchars($estado) ?>
                            </span>
                            <span class="text-xs text-slate-400 font-mono"><?= htmlspecialchars($idReserva) ?></span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#0F3D5E] mt-1"><?= htmlspecialchars($tituloKit) ?></h3>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Propietario: <strong><?= htmlspecialchars($propietario) ?></strong> (<?= htmlspecialchars($facultad) ?>)
                        </p>
                        <div class="flex flex-wrap gap-3 text-xs text-slate-500 mt-2">
                            <span>Del <?= htmlspecialchars($fechaInicio) ?> al <?= htmlspecialchars($fechaFin) ?></span>
                            <span>Lugar: <?= htmlspecialchars($puntoEntrega) ?></span>
                            <span class="font-bold text-[#0F3D5E]">S/ <?= number_format((float)($alq['precio_semanal'] ?? 0), 2) ?>/sem</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap sm:flex-col gap-2 justify-end border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100 sm:min-w-[165px]">
                    <?php if ($estado === 'Pendiente entrega'): ?>
                        <form method="POST" class="w-full">
                            <input type="hidden" name="index_alquiler" value="<?= $idx ?>">
                            <input type="hidden" name="accion_alquiler" value="confirmar_recepcion">
                            <button type="submit" class="w-full bg-[#10B981] text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-emerald-600 transition">
                                Confirmar recepción
                            </button>
                        </form>
                    <?php elseif ($estado === 'En uso'): ?>
                        <form method="POST" class="w-full">
                            <input type="hidden" name="index_alquiler" value="<?= $idx ?>">
                            <input type="hidden" name="accion_alquiler" value="devolver_kit">
                            <button type="submit" class="w-full bg-[#0F3D5E] text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-[#1E3A5F] transition">
                                Marcar como devuelto
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="detalle.php?id=<?= (int)($alq['kit_id'] ?? 1) ?>" class="w-full text-center border border-slate-300 text-slate-700 text-xs font-semibold px-4 py-2 rounded-xl hover:bg-slate-50 transition">
                            Volver a alquilar
                        </a>
                    <?php endif; ?>

                    <?php if ($estado !== 'Devuelto'): ?>
                        <div class="flex gap-1.5 w-full">
                            <button type="button" onclick="abrirChat('<?= htmlspecialchars($propietario, ENT_QUOTES) ?>', '<?= htmlspecialchars($tituloKit, ENT_QUOTES) ?>', '<?= htmlspecialchars($puntoEntrega, ENT_QUOTES) ?>')"
                                class="flex-1 border border-slate-300 text-[#0F3D5E] text-xs font-bold px-3 py-2 rounded-xl hover:bg-slate-50 transition">
                                Chat
                            </button>
                            <a href="https://wa.me/51<?= htmlspecialchars($telWhatsapp) ?>?text=<?= $textoWa ?>" target="_blank" rel="noopener"
                               class="flex-1 text-center bg-[#25D366] text-white text-xs font-bold px-3 py-2 rounded-xl hover:opacity-90 transition">
                                WhatsApp
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="panel-publicados" class="mt-6 space-y-4 <?= $tabActiva === 'publicados' ? '' : 'hidden' ?>">
        <?php foreach ($misPublicados as $kit): ?>
            <?php
                $disp = $kit['estado'] === 'Disponible';
                $badgePub = $disp ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-amber-100 text-amber-800 border-amber-200';
            ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row gap-4 sm:items-center justify-between">
                <div class="flex flex-col sm:flex-row gap-4 sm:items-center">
                    <img src="<?= htmlspecialchars($kit['imagen']) ?>" alt="Kit" class="w-full sm:w-28 h-40 sm:h-24 object-cover rounded-xl bg-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full border <?= $badgePub ?>">
                                <?= htmlspecialchars($kit['estado']) ?>
                            </span>
                            <span class="text-xs font-medium text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full">
                                <?= htmlspecialchars($kit['categoria']) ?>
                            </span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#0F3D5E] mt-1"><?= htmlspecialchars($kit['titulo']) ?></h3>
                        <p class="text-xs text-slate-600 mt-1">
                            Tarifa: <strong class="text-slate-800">S/ <?= number_format((float)$kit['precio_semanal'], 2) ?> / semana</strong>
                            (Ref. nuevo: S/ <?= number_format((float)$kit['precio_nuevo'], 2) ?>)
                        </p>
                    </div>
                </div>

                <div class="flex sm:flex-col gap-2 justify-end border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                    <form method="POST">
                        <input type="hidden" name="kit_id" value="<?= (int)$kit['id'] ?>">
                        <?php if ($disp): ?>
                            <input type="hidden" name="accion_publicado" value="marcar_alquilado">
                            <button type="submit" class="w-full border border-amber-300 bg-amber-50 text-amber-800 text-xs font-bold px-4 py-2 rounded-xl hover:bg-amber-100 transition">
                                Marcar como entregado
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="accion_publicado" value="marcar_disponible">
                            <button type="submit" class="w-full bg-[#10B981] text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-emerald-600 transition">
                                Confirmar devolución
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div id="modal-chat" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="bg-[#0F3D5E] text-white px-5 py-4 flex items-center justify-between">
            <div>
                <p id="chat-nombre" class="font-bold text-sm">Estudiante</p>
                <p id="chat-sub" class="text-[11px] text-emerald-300">Comunidad .edu.pe verificada</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-chat').classList.add('hidden')" class="text-white/80 hover:text-white text-2xl leading-none font-bold">&times;</button>
        </div>

        <div id="chat-mensajes" class="p-4 h-64 overflow-y-auto space-y-2.5 bg-slate-50 text-xs">
            <div class="bg-white border border-slate-200 p-3 rounded-xl max-w-[85%]">
                <p class="font-bold text-[#0F3D5E] mb-0.5">Sistema PrestaPe</p>
                <p id="chat-info-reserva" class="text-slate-600">Punto acordado: Campus Universitario</p>
            </div>
        </div>

        <form id="form-chat" class="p-3 bg-white border-t border-slate-200 flex gap-2">
            <input type="text" id="chat-input" required placeholder="Ej. Estoy en la puerta 3 a las 2:00 pm..."
                   class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:border-[#0F3D5E]">
            <button type="submit" class="bg-[#10B981] text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-emerald-600 transition">
                Enviar
            </button>
        </form>
    </div>
</div>

<script>
function cambiarTab(tab) {
    const panelAlq = document.getElementById('panel-alquilados');
    const panelPub = document.getElementById('panel-publicados');
    const btnAlq = document.getElementById('btn-tab-alquilados');
    const btnPub = document.getElementById('btn-tab-publicados');

    if (tab === 'alquilados') {
        panelAlq.classList.remove('hidden');
        panelPub.classList.add('hidden');
        btnAlq.classList.add('border-[#0F3D5E]', 'text-[#0F3D5E]');
        btnAlq.classList.remove('border-transparent', 'text-slate-500');
        btnPub.classList.remove('border-[#0F3D5E]', 'text-[#0F3D5E]');
        btnPub.classList.add('border-transparent', 'text-slate-500');
    } else {
        panelPub.classList.remove('hidden');
        panelAlq.classList.add('hidden');
        btnPub.classList.add('border-[#0F3D5E]', 'text-[#0F3D5E]');
        btnPub.classList.remove('border-transparent', 'text-slate-500');
        btnAlq.classList.remove('border-[#0F3D5E]', 'text-[#0F3D5E]');
        btnAlq.classList.add('border-transparent', 'text-slate-500');
    }
}

function abrirChat(propietario, kit, punto) {
    document.getElementById('chat-nombre').textContent = propietario;
    document.getElementById('chat-sub').textContent = kit;
    document.getElementById('chat-info-reserva').textContent = 'Reserva activa • Punto de entrega: ' + punto;
    document.getElementById('modal-chat').classList.remove('hidden');
    document.getElementById('chat-input').focus();
}

document.getElementById('form-chat')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const texto = input.value.trim();
    if (!texto) return;

    const box = document.getElementById('chat-mensajes');
    const burbuja = document.createElement('div');
    burbuja.className = 'bg-[#0F3D5E] text-white p-3 rounded-xl max-w-[85%] ml-auto';
    burbuja.textContent = texto;
    box.appendChild(burbuja);
    box.scrollTop = box.scrollHeight;
    input.value = '';
});
</script>

<?php include 'includes/footer.php'; ?>