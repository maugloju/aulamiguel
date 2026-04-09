<?php
    include_once 'conexao.php';

try {
  $sql = "SELECT * FROM cliente";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>Id</th><th>Nome</th><th>Email</th><th>Cpf</th><th>Celular</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['Id'] . "</td>";
      echo "<td>" . $row['Nome'] . "</td>";
      echo "<td>" . $row['Email'] . "</td>";
      echo "<td>" . $row['Cpf'] . "</td>";
      echo "<td>" . $row['Celular'] . "</td>";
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
