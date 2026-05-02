<?php
  require_once("connection.php");

  $id = $_GET["id"];

  if($id){
    $sql = "SELECT * FROM produto WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["id"=>$id]);

    $produto = $stmt->fetch();

    if(empty($produto)){
      header("location: index.php");
    }
  }
    else{
    header("location: index.php");
  }

  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $descricao = $_POST["descricao"];
    $custo = $_POST["custo"];

    $sql = "UPDATE PRODUTO SET descricao = :descricao, custo = :custo WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["descricao"=>$descricao, "custo"=>$custo, "id"=>$id]);

    header("location: index.php");
    exit;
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
    <input type="text" placeholder="Descrição" name="descricao" value="<?php echo $produto["descricao"] ?>"></input>
    <input type="number" placeholder="Custo" name="custo" value="<?php echo $produto["custo"] ?>"></input>
    <button type="submit">Alterar</button>
  </form>
</body>
</html>