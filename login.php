<?php
  include("conexao.php");
    session_start();
  

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $stmt = $conexao -> prepare("select * from clientes where nome = ? and email = ?");
        $stmt->bind_param("ss",$nome,$email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if($resultado->num_rows > 0){
            $cliente = $resultado->fetch_assoc();
            $_SESSION["cliente_id"] = $cliente["id"];
            header("Location: index.php");
            exit();
        }else{
            $erro = "Email ou senha inválidos.";
            echo "<script>alert('$erro');</script>";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <form action="login.php" method="POST">
        <h2>Login</h2>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <button type="submit">Entrar</button>
        <a href="cadastrarcliente.php">Não tem uma conta? Cadastre-se</a>
    </form>
</body>
</html>