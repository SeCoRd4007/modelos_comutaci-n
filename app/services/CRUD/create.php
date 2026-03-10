<?php
// Crea un nuevo registro en la tabla services.
// Recibe el id del cliente desde el select del formulario, aunque el usuario vea nombres.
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

    if ($id_service === "" || $id_client === "" || $name === "") {
        echo json_encode(["ok" => false, "msg" => "Faltan campos obligatorios"]);
        exit;
    }

    $sql = $myPDO->prepare("
        INSERT INTO services (id_service, id_client, name, description)
        VALUES (:id_service, :id_client, :name, :description)
    ");

    $sql->execute([
        ":id_service" => $id_service,
        ":id_client" => $id_client,
        ":name" => $name,
        ":description" => $description
    ]);

    echo json_encode(["ok" => true, "msg" => "Insertado"]);
} catch (Throwable $e) {
    echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}
