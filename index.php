<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// 1. MÓDULO DE LA API (Procesamiento de datos del formulario vía POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: application/json");
    
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $nombre = isset($data['nombre']) ? htmlspecialchars($data['nombre']) : 'Invitado';
    $correo = isset($data['correo']) ? htmlspecialchars($data['correo']) : 'Sin correo';

    echo json_encode([
        "status" => "success",
        "message" => "¡Registro exitoso! Hola $nombre, tus datos fueron procesados correctamente en la nube de Render."
    ]);
    exit;
}

// 2. DESPACHADOR DE LA INTERFAZ (Carga visual vía GET)
if (file_exists('formulario.html')) {
    include_once 'formulario.html';
} else {
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "error",
        "message" => "Error interno: El archivo formulario.html no se localiza en la raíz."
    ]);
}
?>