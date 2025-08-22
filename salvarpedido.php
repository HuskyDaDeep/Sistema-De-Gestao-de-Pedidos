<?php
    session_start();
    include("conexao.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pedido = $_POST["pedido"];
        $cliente_id = $_SESSION["cliente_id"];

        $stmt = $conexao -> prepare("insert into pedidos (cliente_id) VALUES(?)");
        $stmt->bind_param("i",$cliente_id);
        $stmt->execute();
        $stmt->close();

        $pedido_id = $conexao->insert_id;

        foreach ($pedido as $produto_id) {
            $quantidade = $_POST["quantidade_" . $produto_id] ?? 1;
            $stmt = $conexao->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, quantidade) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $pedido_id, $produto_id, $quantidade);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: listarpedidos.php");
        exit();
    }
    else{
        error_log($stmt->error);
    }
 
?>