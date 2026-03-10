<?php
include("../config/connectdb.php");
$myPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header('Content-Type: application/json; charset=utf-8');

try {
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

  if ($id === "") {
    echo json_encode(["ok" => false, "msg" => "Falta id"]);
    exit;
  }

  $sql = $myPDO->prepare("
    UPDATE client
    SET name = :name,
        last_name = :last_name,
        phone = :phone,
        email = :email,
        address = :address
    WHERE id = :id
  ");

  $sql->execute([
    ":id" => $id,
    ":name" => $name,
    ":last_name" => $last_name,
    ":phone" => $phone,
    ":email" => $email,
    ":address" => $address
  ]);

  echo json_encode(["ok" => true, "msg" => "Actualizado"]);
} catch (Throwable $e) {
  echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}