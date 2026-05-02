<?php 
  require_once("connection.php");

  $filtro_produto = $_GET["filtro_produto"] ?? "";

  $sql = "SELECT * FROM produto WHERE descricao LIKE :filtro_produto";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(["filtro_produto" => "%" . $filtro_produto .  "%"]);

  $produtos = $stmt->fetchAll();

  $qtd = count($produtos);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="GET" action="">
    <input type="text" name="filtro_produto"></input>
    <button type="submit">Filtrar</button>
  </form>

  <?php if($qtd == 0): ?>
    <p>Sem produtos encontrados!</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Nome</th>
        <th>Custo</th>
        <th colspan="2">Ações</th>
      </tr>

      <?php foreach($produtos as $produto): ?>
      <tr>
        <td><?php echo $produto["descricao"] ?></td>
        <td><?php echo $produto["custo"] ?></td>
        <td><a href="<?php echo "alterar.php?id=" . $produto["id"] ?>"><button>Alterar</button></a></td>
        <td><a href="<?php echo "delete.php?id=" . $produto['id']; ?>"><button>Excluir</button></a></td>
      </tr>
      <?php endforeach ?>
    </table>
  <?php endif ?>
</body>
</html>