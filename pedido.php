<?php
    include_once 'conexao.php';





$Date_venda = $_POST["Date_venda"];
$cliente_id = $_POST['cliente_id'];
$produto_id = $_POST['produto_id'];
$quantidade = $_POST['quantidade'];


$sql = "INSERT INTO cliente (nome, cep)
VALUES ('".$Date_venda."','".$cliente_id."','".$produto_id."','".$quantidade."')";

 $conn->query($sql); 
  
 Header('location: formpedido.php');
 
  if(mysqli_query($conn, $sql)){
    echo "Pedido cadastrado com sucesso!";
} else {
    echo "Erro: " . mysqli_error($conn);
}
?>




