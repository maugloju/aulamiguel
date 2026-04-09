<?php
    include_once 'conexao.php';





$nome = $_POST["nome"];
$Email = $_POST["Email"];
$Cpf = $_POST["Cpf"];
$Celular = $_POST["Celular"];


$sql = "INSERT INTO cliente (nome, Email, Cpf, Celular)
VALUES ('".$nome."','".$Email."','".$Cpf."','".$Celular."')";

 $conn->query($sql); 
  
 Header('location: listarclientes.php');
  
?>




