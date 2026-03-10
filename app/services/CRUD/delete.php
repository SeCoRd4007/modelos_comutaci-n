<?php
// Elimina un servicio por id_service.
// Se mantiene en un archivo separado para respetar la estructura CRUD original del proyecto.
include("../../clients/config/connectdb.php");

$myPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(["ok" => false, "msg" => "No es POST"]);
        exit;
    }

    $id_service = $_POST["id_service"] ?? "";
    if ($id_service === "") {
        echo json_encode(["ok" => false, "msg" => "Falta id_service"]);
        exit;
    }

    $sql = $myPDO->prepare("DELETE FROM services WHERE id_service = ?");
    $sql->execute([$id_service]);

    echo json_encode(["ok" => true, "msg" => "Eliminado"]);
} catch (Throwable $e) {
    echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}
