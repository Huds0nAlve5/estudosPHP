<?php 
  $host = "localhost";
  $dbname = "simon";
  $username = "root";
  $password = "";

  try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  }
  catch(PDOException $e){
    echo "Erro de conexão: " . $e;
  }
?>