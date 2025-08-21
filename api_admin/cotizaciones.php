<?php
// Configuración de cabeceras
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Manejo de solicitudes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // Responder con 200 OK
    exit;
}

include("includes/conf.php");

// Verifica que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true); // Leer el cuerpo de la solicitud
    $id = $input['id'] ?? null; // Obtener el ID desde el cuerpo de la solicitud

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID no proporcionado.']);
        exit;
    }

    try {
        // Consulta para obtener el valor actual de estatus
        $query = "SELECT * FROM cotizaciones WHERE id_sesion = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();

        // Recuperar todos los resultados
        $cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(
            [
                'success' => true,
                'message' => 'Listado de cotizaciones',
                'cotizaciones' => $cotizaciones,
            ],
        );
        //

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
