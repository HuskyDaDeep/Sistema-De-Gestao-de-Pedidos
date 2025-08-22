<?php
include ("conexao.php");
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $descricao = $_POST["descricao"];
    $stmt = $conexao -> prepare("insert into produtos (nome,descricao,preco) VALUES(?,?,?)");
    if ($preco > 0){
            $stmt->bind_param("sss",$nome,$descricao, $preco);
            $stmt->execute();
            $stmt->close();
    }
  
    else{
             ;
    }
}
?>




<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cadastrarproduto.php">Cadastrar Produto</a></li>
            <li><a href="cadastrarcliente.php">Cadastrar Cliente</a></li>
        </ul>
    </nav>
    <form action="cadastrarproduto.php" method="POST">
    <H2>Cadastro de produtos</H2>

    <label for="nome">Nome do produto</label>
    <input type="text" id="nome" name="nome" required>
    <label for="preco">Valor do produto</label>
    <input type="number" id="preco" name="preco" step="0.01" min="0" required>
    <label for="descricao">Descricao</label>
    <input type="text" id="descricao" name="descricao">
    <button type="submit" value="">Cadastrar</button>
    </form>
    
</body>
</html>