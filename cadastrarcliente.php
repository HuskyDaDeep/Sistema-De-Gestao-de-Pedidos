<?php
    include("conexao.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["nome"]) && isset($_POST["telefone"]) && isset($_POST["endereco"]) && isset($_POST["email"])){
            $nome = $_POST["nome"];
            $telefone = $_POST["telefone"];
            $endereco = $_POST["endereco"];
            $email = $_POST["email"];
            $stmt = $conexao -> prepare("insert into clientes (nome,telefone,endereco,email) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$nome,$telefone, $endereco, $email);
            $stmt->execute();
            $stmt->close();
        }
        else {
            echo "<script>alert('Por favor, preencha todos os campos.');</script>";
        }
       
    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Cliente</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <form action="cadastrarcliente.php" method="POST">
        <h2>Cadastro de Clientes</h2>
        <p> Novo aqui? Cadastre-se para aproveitar nossos serviços!</p>
        <p>Preencha os campos abaixo:</p>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required>

        <label for="endereco">Endereço:</label>
        <input type="text" id="endereco" name="endereco" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <button type="submit">Cadastrar</button>
        <a href="login.php">Já tem uma conta? Faça login</a>   
    </form>
</body>
</html>