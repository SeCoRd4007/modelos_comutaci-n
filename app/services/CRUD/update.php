<?php
// Actualiza un servicio existente en la tabla services.
// Se usa cuando el usuario edita un servicio desde el modal correspondiente.
include("../../clients/config/connectdb.php");

$myPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(["ok" => false, "msg" => "No es POST"]);
        exit;
    }

    $id_service = $_POST["id_service"] ?? "";
    $id_client = $_POST["id_client"] ?? "";
    $name = $_POST["name"] ?? "";
    $description = $_POST["description"] ?? "";

    if ($id_service === "") {
        echo json_encode(["ok" => false, "msg" => "Falta id_service"]);
        exit;
    }

    $sql = $myPDO->prepare("
        UPDATE services
        SET id_client = :id_client,
            name = :name,
            description = :description
        WHERE id_service = :id_service
    ");

    $sql->execute([
        ":id_service" => $id_service,
        ":id_client" => $id_client,
        ":name" => $name,
        ":description" => $description
    ]);

    echo json_encode(["ok" => true, "msg" => "Actualizado"]);
} catch (Throwable $e) {
    echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}
