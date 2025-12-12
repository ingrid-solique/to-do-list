<?php

    $host = 'localhost';
    $db   = 'tasks';
    $user = 'root';
    $pass = '';

    $conexao = new mysqli($host, $user, $pass, $db);

    if ($conexao->connect_error) {
        die("Falha na conexão: " . $conexao->connect_error);
    }

// Define o charset (boa prática para acentos)
$conexao->set_charset("utf8");

// echo "Conexão bem-sucedida!";
    