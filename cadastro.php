<?php
  require_once("connection.php");

  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $descricao = $_POST["descricao"];
    $custo = $_POST["custo"];

    $sql = "INSERT INTO produto (descricao, custo) VALUES (:descricao, :custo)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["descricao"=>$descricao, "custo" => $custo]);
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="POST" action="">
    <input type="text" placeholder="Descrição" name="descricao"></input>
    <input type="number" placeholder="Custo" name="custo"></input>
    <button type="submit">Cadastrar</button>
  </form>
</body>
</html>