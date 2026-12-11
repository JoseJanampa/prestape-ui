<?php
$tituloPagina = "PrestaPe | Alquila y comparte kits académicos";
include 'includes/header.php';

$kitsDestacados = [
    [
        "titulo" => "Kit Completo de Arduino y Sensores",
        "categoria" => "Electrónica",
        "precio" => "S/ 120 / ciclo",
        "estado" => "Verificado",
        "facultad" => "Ing. de Sistemas"
    ],
    [
        "titulo" => "Microscopio Binocular Académico",
        "categoria" => "Medicina",
        "precio" => "S/ 95 / ciclo",
        "estado" => "Disponible",
        "facultad" => "Ciencias de la Salud"
    ],
    [
        "titulo" => "Kit Profesional de Dibujo Técnico",
        "categoria" => "Arquitectura",
        "precio" => "S/ 60 / ciclo",
        "estado" => "Disponible",
        "facultad" => "Arquitectura"
    ]
];
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-14 md:py-20 text-center">
    <span class="inline-block bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">
        Red Estudiantil Verificada
    </span>
    <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 max-w-3xl mx-auto leading-tight">
        Alquila y comparte kits académicos en tu campus
    </h1>
    <p class="mt-5 text-lg text-slate-600 max-w-2xl mx-auto">
        Accede a los materiales que necesitas para este ciclo pagando mucho menos y coordinando entregas seguras dentro de tu facultad.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="explorar.php" class="bg-blue-600 text-white font-medium px-6 py-3 rounded-xl hover:bg-blue-700 transition shadow-sm">
            Explorar kits disponibles
        </a>
        <a href="publicar.php" class="bg-white text-slate-700 font-medium px-6 py-3 rounded-xl border border-slate-300 hover:bg-slate-50 transition">
            Publicar mi kit
        </a>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Kits cerca de ti</h2>
        <a href="explorar.php" class="text-sm font-medium text-blue-600 hover:underline">Ver todos &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($kitsDestacados as $kit): ?>
            <article class="bg-white p-6 rounded-2xl border border-slate-200 hover:shadow-md hover:border-blue-200 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md">
                            <?= $kit['categoria'] ?>
                        </span>
                        <span class="text-xs text-emerald-600 font-medium">● <?= $kit['estado'] ?></span>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-1"><?= $kit['titulo'] ?></h3>
                    <p class="text-xs text-slate-500 mb-4"><?= $kit['facultad'] ?></p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="font-bold text-slate-900"><?= $kit['precio'] ?></span>
                    <a href="explorar.php" class="text-sm font-medium text-blue-600 hover:text-blue-700">Reservar &rarr;</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>