<?php

include("../config/connectdb.php");
$myPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header('Content-Type: application/json; charset=utf-8');

try {
  if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["ok" => false, "msg" => "No es POST"]);
    exit;
  }

  $id = $_POST["id"] ?? "";
  if ($id === "") {
    echo json_encode(["ok" => false, "msg" => "Falta id"]);
    exit;
  }

  $sql = $myPDO->prepare("DELETE FROM client WHERE id = ?");
  $sql->execute([$id]);

  echo json_encode(["ok" => true, "msg" => "Eliminado"]);
} catch (Throwable $e) {
  echo json_encode(["ok" => false, "msg" => $e->getMessage()]);
}