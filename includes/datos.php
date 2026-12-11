<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simulación de inicio/cierre de sesión institucional
if (isset($_GET['logout'])) {
    unset($_SESSION['usuario']);
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['kits'])) {
    $_SESSION['kits'] = [
        [
            "id" => 1,
            "titulo" => "Kit Completo Arduino Uno R3 + Sensores",
            "categoria" => "Electrónica",
            "precio_semanal" => 25,
            "precio_nuevo" => 80,
            "estado" => "Disponible",
            "propietario" => "Carlos Mendoza",
            "facultad" => "FISI • Ing. de Sistemas",
            "imagen" => "https://images.unsplash.com/photo-1553406830-ef2513450d76?auto=format&fit=crop&w=800&q=80"
        ],
        [
            "id" => 2,
            "titulo" => "Kit de Prácticas de Química Orgánica",
            "categoria" => "Ciencias",
            "precio_semanal" => 20,
            "precio_nuevo" => 65,
            "estado" => "Disponible",
            "propietario" => "Valeria Quispe",
            "facultad" => "Facultad de Química",
            "imagen" => "https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80"
        ],
        [
            "id" => 3,
            "titulo" => "Set de Dibujo Técnico y Escalímetro",
            "categoria" => "Mecánica/Otros",
            "precio_semanal" => 15,
            "precio_nuevo" => 50,
            "estado" => "Alquilado",
            "propietario" => "Diego Huamán",
            "facultad" => "Facultad de Ing. Industrial",
            "imagen" => "https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80"
        ]
    ];
}

function calcularAhorro($semanal, $nuevo) {
    return $nuevo > 0 ? round((($nuevo - $semanal) / $nuevo) * 100) : 0;
}