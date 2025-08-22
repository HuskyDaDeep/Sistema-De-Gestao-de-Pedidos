<?php
session_start();
include 'conexao.php';

if (isset($_POST['pedido'])) {
    $ids = $_POST['pedido'];

    $stmtItens = $conexao->prepare("DELETE FROM itens_pedido WHERE id = ?");

    foreach ($ids as $id) {
        $stmtItens->bind_param("i", $id);
        $stmtItens->execute();
    }

    $stmtItens->close();
}
if (!isset($_SESSION["cliente_id"])) {
        header("Location: login.php");
        exit();
    }
     $stmt = $conexao->prepare("SELECT itens_pedido.id as item_id, produtos.descricao, produtos.nome, produtos.preco, itens_pedido.quantidade
FROM pedidos
JOIN itens_pedido ON pedidos.id = itens_pedido.pedido_id
JOIN produtos ON itens_pedido.produto_id = produtos.id
WHERE pedidos.cliente_id = ?");

    

    $stmt->bind_param("i", $_SESSION["cliente_id"]);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Pedidos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
        </ul>
    </nav>
    <form action="excluirpedidos.php" method="POST">
        <?php
        echo "<h1>Bem-vindo ao Sistema de Gestão de Pedidos!</h1>";
        echo "<p>Escolha os pedidos que deseja excluir:</p>";
            if ($resultado->num_rows > 0) {
                echo "<div class='produtos'>";
               while($produto = $resultado->fetch_assoc()){
                
                    echo "<input type='checkbox' id='item_".$produto['item_id']."' name='pedido[]' value='".$produto['item_id']."'>";
                    echo "<label for='item_".$produto['item_id']."' class='card'>
                    <h3>".$produto['nome']."</h3>
                    <p>".$produto['descricao']."</p>
                    <p>R$ ".$produto['preco']."</p>
                    <p>ID do Item: ".$produto['item_id']."</p>
                    </label>";
                }
                    echo "</div>";
                    echo "<button type='submit'>Excluir Pedido</button>";
            
            } else {
                echo "<h2>Nenhum pedido encontrado.</h2>";
                echo "<p>Volte para a pagina inicial e faça um novo pedido.</p>";
                echo "<a href='index.php' class='button'>Pagina Inicial</a>";
            }
         ?>
   
    </form>
</body>
</html>

