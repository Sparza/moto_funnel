<?php
// Establecer el encabezado para permitir solicitudes desde cualquier origen
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

include("includes/conf.php");

require "vendor/autoload.php"; // Asegúrate de tener la biblioteca JWT instalada

use \Firebase\JWT\JWT;

$key = "jbbk4"; // Cambia esto a una clave segura
//echo json_encode(['success' => true, 'message' => 'Inicio de sesión exitoso.']);

// Verifica si se recibieron los datos del POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $correo = $input['email'] ?? null;
    $clave = $input['password'] ?? null;

    if (!$correo || !$clave) {
        echo json_encode(['success' => false, 'message' => 'Correo y clave son requeridos.']);
        exit;
    }


    try {
        // Consulta para verificar las credenciales
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo ");
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $clave_encriptada = $resultado['clave'];
            if (password_verify($clave, $clave_encriptada)) {

                // Generar el token JWT
                $payload = [
                    "iss" => "sparza.space", // Emisor del token
                    "iat" => time(), // Tiempo de emisión
                    "exp" => time() + (60 * 60 * 24), // Tiempo de expiración (24 horas)
                    "data" => [
                        "id" => $resultado['id'], // ID del usuario
                        "email" => $resultado['correo'] // Correo del usuario
                    ]
                ];

                $token = JWT::encode($payload, $key, 'HS256');

                echo json_encode(['success' => true,
                                         'message' => 'Inicio de sesión exitoso.',
                                         'token' => $token
                                        ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas.']);
            }

        } else {
            echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas. ' . $correo . ' ' . $clave]);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al procesar la solicitud.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
