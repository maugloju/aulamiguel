<?php
    include_once 'conexao.php';





$nome = $_POST["nome"];
$Descrição = $_POST["Descrição"];
$Quantidade = $_POST["Quantidade"];
$validade = $_POST["validade"];


$sql = "INSERT INTO cliente (nome, Descrição, Quantidade, validade)
VALUES ('".$nome."','".$Descrição."','".$Quantidade."','".$validade."')";

 $conn->query($sql); 
  
 Header('location: pagina4.php');
  
?>




