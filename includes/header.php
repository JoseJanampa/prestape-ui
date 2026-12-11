<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
function claseActiva($archivo, $actual) {
    return $archivo === $actual 
        ? 'text-blue-600 font-semibold border-b-2 border-blue-600 pb-1' 
        : 'text-slate-600 hover:text-blue-600 transition';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?? 'PrestaPe | Red Académica' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 text-xl font-bold tracking-tight text-blue-600">
                <span class="bg-blue-600 text-white w-8 h-8 rounded-lg flex items-center justify-center text-sm font-extrabold">P</span>
                <span>Presta<span class="text-slate-900">Pe</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm">
                <a href="index.php" class="<?= claseActiva('index.php', $paginaActual) ?>">Inicio</a>
                <a href="explorar.php" class="<?= claseActiva('explorar.php', $paginaActual) ?>">Explorar Kits</a>
                <a href="publicar.php" class="<?= claseActiva('publicar.php', $paginaActual) ?>">Publicar</a>
            </nav>

            <a href="publicar.php" class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-xl hover:bg-blue-700 transition shadow-sm">
                + Publicar kit
            </a>
        </div>
    </header>

    <main class="flex-grow">