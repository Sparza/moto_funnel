<?php
// Establecer el encabezado para permitir solicitudes desde cualquier origen
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");


// Generar datos ficticios
$datos = [
    ["nombre" => "Carlos López", "telefono" => "1234567890", "fecha" => "2024-12-19"],
    ["nombre" => "Ana Pérez", "telefono" => "9876543210", "fecha" => "2024-12-18"],
    ["nombre" => "Luis Gómez", "telefono" => "5678901234", "fecha" => "2024-12-17"],
    ["nombre" => "Marta Rodríguez", "telefono" => "6789012345", "fecha" => "2024-12-16"],
    ["nombre" => "Jorge Martínez", "telefono" => "3456789012", "fecha" => "2024-12-15"],
    ["nombre" => "Elena Gutiérrez", "telefono" => "2345678901", "fecha" => "2024-12-14"],
    ["nombre" => "Pedro Sánchez", "telefono" => "7890123456", "fecha" => "2024-12-13"],
    ["nombre" => "Laura Ramírez", "telefono" => "8901234567", "fecha" => "2024-12-12"],
    ["nombre" => "Sofía Torres", "telefono" => "9012345678", "fecha" => "2024-12-11"],
    ["nombre" => "Tomás Castillo", "telefono" => "0123456789", "fecha" => "2024-12-10"],
    ["nombre" => "Gabriela Morales", "telefono" => "1122334455", "fecha" => "2024-12-09"],
    ["nombre" => "Ricardo Vega", "telefono" => "2233445566", "fecha" => "2024-12-08"],
    ["nombre" => "Natalia Herrera", "telefono" => "3344556677", "fecha" => "2024-12-07"],
    ["nombre" => "Adrián Campos", "telefono" => "4455667788", "fecha" => "2024-12-06"],
    ["nombre" => "Valeria Cruz", "telefono" => "5566778899", "fecha" => "2024-12-05"],
    ["nombre" => "Miguel Durán", "telefono" => "6677889900", "fecha" => "2024-12-04"],
    ["nombre" => "Patricia Blanco", "telefono" => "7788990011", "fecha" => "2024-12-03"],
    ["nombre" => "Javier Paredes", "telefono" => "8899001122", "fecha" => "2024-12-02"],
    ["nombre" => "Liliana Díaz", "telefono" => "9900112233", "fecha" => "2024-12-01"],
    ["nombre" => "Rodrigo Solís", "telefono" => "1011121314", "fecha" => "2024-11-30"],
    ["nombre" => "Mariana Flores", "telefono" => "1213141516", "fecha" => "2024-11-29"],
    ["nombre" => "Isabel Luna", "telefono" => "1314151617", "fecha" => "2024-11-28"],
    ["nombre" => "Andrés Peña", "telefono" => "1415161718", "fecha" => "2024-11-27"],
    ["nombre" => "Camila Ríos", "telefono" => "1516171819", "fecha" => "2024-11-26"],
    ["nombre" => "Esteban Reyes", "telefono" => "1617181920", "fecha" => "2024-11-25"],
    ["nombre" => "Karla Guerrero", "telefono" => "1718192021", "fecha" => "2024-11-24"],
    ["nombre" => "Fernando Vargas", "telefono" => "1819202122", "fecha" => "2024-11-23"],
    ["nombre" => "Rosa Medina", "telefono" => "1920212223", "fecha" => "2024-11-22"],
    ["nombre" => "Diego Chávez", "telefono" => "2021222324", "fecha" => "2024-11-21"]
];

// Devolver los datos como un objeto JSON
//echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
include("includes/conf.php");

// Obtener el número de página desde el parámetro GET (por defecto, página 1)
$pagina = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

// Definir el número de registros por página
$registrosPorPagina = 30;

// Calcular el offset
$offset = ($pagina - 1) * $registrosPorPagina;

try {
    // Preparar la consulta con paginación y orden
    $stmt = $pdo->prepare("
        SELECT * 
        FROM leads 
        ORDER BY fecha DESC, id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Obtener resultados
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retornar los registros como JSON
    //echo json_encode($resultados, JSON_NUMERIC_CHECK);
    echo json_encode($resultados);
} catch (PDOException $e) {
    echo json_encode(["errori" => "Error al obtener los registros: " . $e->getMessage()]);
    exit;
}




?>
