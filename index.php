


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pronto Atendimento</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body> 
    <nav>
        <ul>
            <li><a href="listarpedidos.php">Listar Pedidos</a></li>
        </ul>
    </nav>
    <form action="salvarpedido.php" method="POST">
        
   <?php
        session_start();
        include("conexao.php");
        $stmt = $conexao -> prepare("select * from produtos");
        $stmt->execute();
        $resultado = $stmt->get_result();
        if(isset($_SESSION["cliente_id"])){
            echo "<h1>Bem-vindo ao Sistema de Gestão de Pedidos!</h1>";
            echo "<div class='produtos'>";
            while($produto = $resultado->fetch_assoc()){
                
                echo "<input type='checkbox' id='pedido_".$produto['id']."' name='pedido[]' value='".$produto['id']."'>";
                echo "<label for='pedido_".$produto['id']."' class='card'>
                <h3>".$produto['nome']."</h3>
                <p>".$produto['descricao']."</p>
                <p>R$ ".$produto['preco']."</p>
                <input type='number' name='quantidade_".$produto['id']."' min='1' value='1'>
                </label>";
               

            }
            echo "</div>";
            echo "<button type='submit'>Finalizar Pedido</button>";
        } else {
            echo "<h1>Bem-vindo ao Sistema de Gestão de Pedidos! Por favor, faça login ou cadastre-se.</h1>";
            echo "<button type='button' onclick=\"window.location.href='login.php'\">Login</button>";
        }
        ?>
        
   </form>
</body>
</html>