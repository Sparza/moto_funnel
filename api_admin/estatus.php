<?php
// Configuración de encabezados
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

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
        $query = "SELECT estatus FROM leads WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $currentEstatus = $result['estatus'];

            // Alternar el estatus: 0 a 1 o 1 a 0
            $newEstatus = $currentEstatus == 1 ? 0 : 1;

            // Actualizar el estatus en la base de datos
            $updateQuery = "UPDATE leads SET estatus = :estatus WHERE id = :id";
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindParam(':estatus', $newEstatus, PDO::PARAM_INT);
            $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $updateStmt->execute();

            echo json_encode(['success' => true, 'message' => 'Estatus actualizado correctamente.', 'newEstatus' => $newEstatus]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID no encontrado.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
