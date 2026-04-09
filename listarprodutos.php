<?php
    include_once 'conexao.php';

try {
  $sql = "SELECT * FROM produto";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>Id</th><th>Nome</th><th>Descrição</th><th>Quantidade</th><th>validade</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['Id'] . "</td>";
      echo "<td>" . $row['Nome'] . "</td>";
      echo "<td>" . $row['Descrição'] . "</td>";
      echo "<td>" . $row['Quantidade'] . "</td>";
      echo "<td>" . $row['validade'] . "</td>";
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
