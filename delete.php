<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
require_once 'conexao.php';
if ($conexao) {
    
    $sql = "DELETE FROM task WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('i', $id);

    if($stmt->execute()){
        header("Location: index.php");
        exit();
    }else{
        echo "Falha!";
    }
}
?>