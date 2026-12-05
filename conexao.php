<?php

$host=getenv('DB_HOST') ?: 'localhost';
$usuario=getenv('DB_USER') ?: 'root';
$senha=getenv('DB_PASS') ?: '';
$banco=getenv('DB_NAME') ?: 'Catalogo';
$endereco = "mysql:host=$host; dbname=$banco; charset=utf8mb4"; 

try{
    $conexao = new PDO($endereco, $usuario, $senha);
}catch(PDOException $e){
    die("Erro ao conectar com o banco de dados!: ". $e->getMessage());
}

?>