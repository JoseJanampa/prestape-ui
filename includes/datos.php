<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtener correo del usuario activo (vacío si no inició sesión)
$correoActivo = $_SESSION['usuario']['correo'] ?? '';

if (!isset($_SESSION['favoritos_cuenta']) || !is_array($_SESSION['favoritos_cuenta'])) {
    $_SESSION['favoritos_cuenta'] = [];
}

// Sincronizar $_SESSION['favoritos'] solo con la cuenta activa
$_SESSION['favoritos'] = $correoActivo !== ''
    ? ($_SESSION['favoritos_cuenta'][$correoActivo] ?? [])
    : [];

// Endpoint rápido (AJAX) para agregar/quitar favorito por cuenta
if (isset($_GET['toggle_fav'])) {
    header('Content-Type: application/json');
    if ($correoActivo === '') {
        echo json_encode(['ok' => false, 'requiere_login' => true]);
        exit;
    }

    $idFav = (int)$_GET['toggle_fav'];
    if ($idFav > 0) {
        $lista = $_SESSION['favoritos_cuenta'][$correoActivo] ?? [];
        if (in_array($idFav, $lista, true)) {
            $lista = array_values(array_diff($lista, [$idFav]));
            $guardado = false;
        } else {
            $lista[] = $idFav;
            $guardado = true;
        }
        $_SESSION['favoritos_cuenta'][$correoActivo] = $lista;
        $_SESSION['favoritos'] = $lista;

        echo json_encode([
            'ok' => true,
            'guardado' => $guardado,
            'total' => count($lista)
        ]);
        exit;
    }
}

// Simulación de inicio/cierre de sesión institucional
if (isset($_GET['logout'])) {
    unset($_SESSION['usuario']);
    header("Location: index.php");
    exit;
}

// Permite recargar el catálogo base visitando ?reset_datos=1
if (isset($_GET['reset_datos'])) {
    unset($_SESSION['kits']);
}

if (!isset($_SESSION['kits'])) {
    $_SESSION['kits'] = [
        [
            "id" => 1,
            "titulo" => "Kit Completo Arduino Uno R3 + 22 Sensores",
            "categoria" => "Electrónica",
            "precio_semanal" => 25,
            "precio_nuevo" => 85,
            "estado" => "Disponible",
            "propietario" => "Carlos Mendoza",
            "facultad" => "UNMSM • FISI",
            "imagen" => "https://images.unsplash.com/photo-1553406830-ef2513450d76?auto=format&fit=crop&w=800&q=80",
            "componentes" => ["Placa Arduino Uno R3", "Cable USB tipo B", "Protoboard 830 pts", "Sensor ultrasónico HC-SR04", "Módulo Bluetooth HC-05", "40x Cables jumper", "Caja organizadora"]
        ],
        [
            "id" => 2,
            "titulo" => "Kit de Prácticas de Química Orgánica",
            "categoria" => "Ciencias",
            "precio_semanal" => 20,
            "precio_nuevo" => 65,
            "estado" => "Disponible",
            "propietario" => "Valeria Quispe",
            "facultad" => "PUCP • Ciencias e Ing.",
            "imagen" => "https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80",
            "componentes" => ["2x Matraces Erlenmeyer 250ml", "6x Tubos de ensayo Pyrex", "Gradilla metálica", "Pipeta graduada 10ml", "Propipeta de goma", "Lentes de seguridad"]
        ],
        [
            "id" => 3,
            "titulo" => "Set de Dibujo Técnico, Escalímetro y Tablero",
            "categoria" => "Mecánica/Otros",
            "precio_semanal" => 15,
            "precio_nuevo" => 55,
            "estado" => "Alquilado",
            "propietario" => "Diego Huamán",
            "facultad" => "UNI • Ing. Industrial",
            "imagen" => "https://thumbs.dreamstime.com/b/juego-profesional-de-herramientas-dibujo-t%C3%A9cnico-y-dise%C3%B1o-vista-plana-429685381.jpg",
            "componentes" => ["Escuadras profesionales 45° y 60°", "Escalímetro triangular", "Compás de precisión metálico", "Estilógrafos 0.2, 0.4 y 0.8", "Estuche rígido"]
        ],
        [
            "id" => 4,
            "titulo" => "Kit IoT ESP32 WiFi + Pantalla OLED + Relés",
            "categoria" => "Electrónica",
            "precio_semanal" => 22,
            "precio_nuevo" => 75,
            "estado" => "Disponible",
            "propietario" => "Lucía Torres",
            "facultad" => "UNI • FIEE",
            "imagen" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80",
            "componentes" => ["Placa ESP32 DevKit V1", "Pantalla OLED 0.96 I2C", "Sensor DHT22 temperatura", "Módulo relé 2 canales", "Cable Micro-USB de datos", "Protoboard"]
        ],
        [
            "id" => 5,
            "titulo" => "Microscopio Óptico Binocular + Láminas",
            "categoria" => "Ciencias",
            "precio_semanal" => 45,
            "precio_nuevo" => 320,
            "estado" => "Disponible",
            "propietario" => "Mateo Paredes",
            "facultad" => "UPCH • Medicina Humana",
            "imagen" => "https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=800&q=80",
            "componentes" => ["Microscopio binocular 40x-1000x", "Fuente de alimentación", "10x Portaobjetos limpios", "Caja de cubreobjetos", "Aceite de inmersión", "Funda protectora"]
        ],
        [
            "id" => 6,
            "titulo" => "Multímetro Digital True RMS + Fuente DC",
            "categoria" => "Electrónica",
            "precio_semanal" => 28,
            "precio_nuevo" => 110,
            "estado" => "Disponible",
            "propietario" => "Andrés Salazar",
            "facultad" => "UTEC • Ing. Electrónica",
            "imagen" => "https://www.bosch-professional.com/pe/es/ocsmedia/518727-117/application-image/1434x828/multimetro-digital-pro-gdm-600-15-0601077300.jpg",
            "componentes" => ["Multímetro digital autorrango", "Puntas de prueba de silicona", "Termocupla tipo K", "Pinzas cocodrilo", "Batería 9V instalada", "Estuche acolchado"]
        ],
        [
            "id" => 7,
            "titulo" => "Kit de Topografía: Nivel Óptico y Mira",
            "categoria" => "Mecánica/Otros",
            "precio_semanal" => 50,
            "precio_nuevo" => 420,
            "estado" => "Disponible",
            "propietario" => "Fernanda Rojas",
            "facultad" => "UPC • Ing. Civil",
            "imagen" => "https://i.ebayimg.com/images/g/qDkAAeSwQX1q5n1x/s-l1200.webp",
            "componentes" => ["Nivel óptico automático", "Trípode de aluminio ajustable", "Mira topográfica plegable 4m", "Plomada física", "Maletín rígido de transporte"]
        ],
        [
            "id" => 8,
            "titulo" => "Raspberry Pi 4 (4GB) + Cámara + Carcasa",
            "categoria" => "Electrónica",
            "precio_semanal" => 35,
            "precio_nuevo" => 240,
            "estado" => "Disponible",
            "propietario" => "Jose Janampa",
            "facultad" => "UNMSM • FISI",
            "imagen" => "https://upload.wikimedia.org/wikipedia/commons/1/10/Raspberry_Pi_4_Model_B_-_Top.jpg?utm_source=es.wikipedia.org&utm_campaign=index&utm_content=original",
            "componentes" => ["Raspberry Pi 4 Model B 4GB", "Fuente oficial USB-C 5V 3A", "MicroSD 32GB con Raspberry Pi OS", "Cámara Pi Cam v2", "Cable Micro-HDMI", "Disipadores instalados"]
        ],
        [
            "id" => 9,
            "titulo" => "Kit de Disección y Sutura Quirúrgica",
            "categoria" => "Ciencias",
            "precio_semanal" => 18,
            "precio_nuevo" => 65,
            "estado" => "Disponible",
            "propietario" => "Camila Navarro",
            "facultad" => "UNMSM • San Fernando",
            "imagen" => "https://api.laleo.com/public/images/ESTUCHES/laleo_7500399011012-estuche-de-diseccion-de-16-piezas-hergom-silvery-acero-inoxidable.jpeg",
            "componentes" => ["Portaagujas Mayo-Hegar", "Pinza de disección con dientes", "Tijera quirúrgica recta", "Mango de bisturí N° 4", "Almohadilla de práctica de silicona", "Estuche de acero"]
        ],
        [
            "id" => 10,
            "titulo" => "Calibrador Vernier Digital + Micrómetro",
            "categoria" => "Mecánica/Otros",
            "precio_semanal" => 18,
            "precio_nuevo" => 85,
            "estado" => "Disponible",
            "propietario" => "Rodrigo Chávez",
            "facultad" => "UNAC • Ing. Mecánica",
            "imagen" => "https://cdn.pixabay.com/photo/2014/09/19/19/55/vernier-caliper-452987_1280.jpg",
            "componentes" => ["Pie de rey digital acero inox 150mm", "Micrómetro exterior 0-25mm", "Llave de calibración", "Pila LR44 de repuesto", "Estuche protector"]
        ],
        [
            "id" => 11,
            "titulo" => "Kit de Titulación y Volumetría Analítica",
            "categoria" => "Ciencias",
            "precio_semanal" => 24,
            "precio_nuevo" => 90,
            "estado" => "Alquilado",
            "propietario" => "Sofía Delgado",
            "facultad" => "UNMSM • FQIQ",
            "imagen" => "https://tplabinc.com/tienda/images/blog/material-volumetrico.webp",
            "componentes" => ["Bureta de vidrio 50ml llave teflón", "Soporte universal con base", "Pinza doble para bureta", "2x Vasos de precipitados 100ml", "Piseta de laboratorio"]
        ],
        [
            "id" => 12,
            "titulo" => "Kit Maquetación Arquitectónica + Cutter",
            "categoria" => "Mecánica/Otros",
            "precio_semanal" => 16,
            "precio_nuevo" => 60,
            "estado" => "Disponible",
            "propietario" => "Gabriel Villalobos",
            "facultad" => "PUCP • Arquitectura",
            "imagen" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRk71kMNSR6qMHzeMLfDl_qMdmse-61D1IOKSpLZpKUj-WD1E6M6VpFQBM&s=10",
            "componentes" => ["Base de corte autorreparable A2", "Regla metálica antideslizante 60cm", "Bisturí de precisión + 10 cuchillas", "Escalímetro de arquitectura", "Pinzas de sujeción"]
        ]
    ];
}

function calcularAhorro($semanal, $nuevo) {
    return $nuevo > 0 ? round((($nuevo - $semanal) / $nuevo) * 100) : 0;
}