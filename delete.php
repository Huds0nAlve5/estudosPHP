<?php
  require_once("connection.php");

  if($_SERVER["REQUEST_METHOD"] == "GET"){
    $id = $_GET["id"];

    if($id){
      $sql = "DELETE FROM produto WHERE id = :id";
      $stmt = $pdo->prepare($sql);
      $stmt->execute(["id" => $id]);
    }

    header("location: index.php");
    exit;
  }
?>