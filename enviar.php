<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "cadastro";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);


$nome = $_POST['txt_nome'];
$email = $_POST['txt_email'];
$data = $_POST['txt_data'];


$sql = "INSERT INTO clientes (nome, email, data_cadastro) VALUES ('$nome', '$email', '$data')";

if (mysqli_query($conexao, $sql)) {
    echo "Cliente salvo com sucesso!";
} else {
    echo "Erro ao salvar: " . mysqli_error($conexao);
}

mysqli_close($conexao);
?>