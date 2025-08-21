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

$data = json_decode(file_get_contents("php://input"), true);

// Validar que el ID esté presente en la solicitud
if (!isset($data['id']) || !is_numeric($data['id'])) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(["success" => false, "message" => "ID no válido o no proporcionado"]);
    exit;
}

$id = (int)$data['id'];

try {
    // Consulta para obtener el valor actual de estatus
    $query = "SELECT id_sesion FROM leads WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $ids = $result['id_sesion'];

        $stmt2 = $pdo->prepare("DELETE FROM cotizaciones WHERE id_sesion = :ids");
        $stmt2->bindParam(':ids', $ids, PDO::PARAM_STR);
        $stmt2->execute();
    
    }

    $stmt = $pdo->prepare("DELETE FROM leads WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Registro eliminado correctamente"]);
    } else {
        echo json_encode(["success" => false, "message" => "No se encontró ningún registro con ese ID"]);
    }
} catch (PDOException $e) {
    http_response_code(500); // Error interno del servidor
    echo json_encode(["success" => false, "message" => "Error al eliminar el registro: " . $e->getMessage()]);
}

// Cerrar la conexión PDO
$pdo = null;
?>
