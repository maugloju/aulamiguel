<?php
    include_once 'conexao.php';

try {
  $sql = "SELECT * FROM pedido";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>Id</th><th>Date_venda</th><th>cliente_id</th><th>produto_id</th><th>quantidade</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['Id'] . "</td>";
      echo "<td>" . $row['Date_venda'] . "</td>";
      echo "<td>" . $row['cliente_id'] . "</td>";
      echo "<td>" . $row['produto_id'] . "</td>";
      echo "<td>" . $row['quantidade'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  }else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;
?>
