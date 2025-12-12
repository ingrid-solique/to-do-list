<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
require_once 'conexao.php';
if ($conexao) {
    $completed = $_GET['do'] == 'c' ? 'S' : 'N';

    $sql = "UPDATE task SET completed = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('si', $completed, $id);

    if($stmt->execute()){
        header("Location: index.php");
        exit();
    }else{
        echo "Falha!";
    }
}
?>