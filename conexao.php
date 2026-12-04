<?php

$host=getenv('DB_HOST') ?: 'localhost';
$usuario=getenv('DB_USER') ?: 'root';
$senha=getenv('DB_PASS') ?: '';
$banco=getenv('DB_NAME') ?: 'Catalogo';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conexao = new mysqli($host, $usuario, $senha, $banco);

$conexao->set_charset('utf8mb4');