<?php
include("../include/conf.php");
include("includes/headers.php");


try {
    // Leer el cuerpo del request
    $input = json_decode(file_get_contents("php://input"), true);

    // Validar datos obligatorios
    if (
        !isset(
        $input['selectedMoto'],
        $input['cuotaInicial'],
        $input['mesesCredito'],
        $input['tasaInteres'],
        $input['whatsapp'],
        $input['nombre'],
        $input['fecnac'],
        $input['session'],
        $input['id_comercio']
    )
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Faltan datos obligatorios"]);
        exit;
    }

    // Asignar variables
    $id_modelo = $input['selectedMoto'];
    $inicial = $input['cuotaInicial'];
    $cuotas = $input['mesesCredito'];
    $telefono = $input['whatsapp'];
    $nombre = $input['nombre'];
    $fec_nacimiento = $input['fecnac'];
    $id_comercio = $input['id_comercio'];
    $id_sesion = $input['session'];


    // Consulta para verificar si existe un registro con el id_sesion
    $query = "SELECT COUNT(*) FROM leads WHERE id_sesion = :id_sesion";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id_sesion', $id_sesion);
    $stmt->execute();

    $exists = $stmt->fetchColumn();

    if ($exists == 0) {

        // Insertar datos en LEADS
        $stmt2 = $pdo->prepare("
        INSERT INTO leads (id_sesion, id_comercio, nombre, telefono, fec_nacimiento) 
        VALUES (:id_sesion, :id_comercio, :nombre, :telefono, :fec_nacimiento)
        ");
        $stmt2->bindParam(':id_sesion', $id_sesion);
        $stmt2->bindParam(':id_comercio', $id_comercio, PDO::PARAM_INT);
        $stmt2->bindParam(':nombre', $nombre);
        $stmt2->bindParam(':telefono', $telefono);
        $stmt2->bindParam(':fec_nacimiento', $fec_nacimiento);
        $stmt2->execute();

    }

    // Insertar datos en COTIZACIONES
    $stmt3 = $pdo->prepare("
            INSERT INTO cotizaciones (id_sesion, id_modelo, inicial, cuotas) 
            VALUES (:id_sesion, :id_modelo, :inicial, :cuotas)
            ");
    $stmt3->bindParam(':id_sesion', $id_sesion);
    $stmt3->bindParam(':id_modelo', $id_modelo);
    $stmt3->bindParam(':inicial', $inicial);
    $stmt3->bindParam(':cuotas', $cuotas, PDO::PARAM_INT);
    $stmt3->execute();

    // Respuesta exitosa
    echo json_encode(["success" => true, "message" => "Datos guardados correctamente"]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error en el servidor: " . $e->getMessage()]);
}
?>