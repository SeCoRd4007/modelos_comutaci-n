<?php
include("../config/connectdb.php");

$myPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


try {
    // Validar que llegue POST
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(["ok" => false, "msg" => "No es POST"]);
        exit;
    }

    $id        = $_POST["id"] ?? "";
    $name      = $_POST["name"] ?? "";
    $last_name = $_POST["last_name"] ?? "";
    $phone     = $_POST["phone"] ?? "";
    $email     = $_POST["email"] ?? "";
    $address   = $_POST["address"] ?? "";

    if ($id === "" || $name === "") {
        echo json_encode(["ok" => false, "msg" => "Faltan campos (id o name)"]);
        exit;
    }

    $sql = $myPDO->prepare("
        INSERT INTO client (id, name, last_name, phone, email, address)
        VALUES (:id, :name, :last_name, :phone, :email, :address)
    ");

    $sql->execute([
        ":id" => $id,
        ":name" => $name,
        ":last_name" => $last_name,
        ":phone" => $phone,
        ":email" => $email,
        ":address" => $address,
    ]);

    echo json_encode(["ok" => true, "msg" => "Insertados"]);
} catch (Throwable $e) {
    echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}