<?php
require_once 'conexao.php';

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$id = $_COOKIE['usuario_id'] ?? '';
$assinatura = $_COOKIE['assinatura'] ?? '';

if ($id === '' || !hash_equals(hash_hmac('sha256', $id, CHAVE_COOKIE), $assinatura)) {
    header('Location: login.php');
    exit;
}

$stmt = $conexao->prepare('SELECT nome FROM usuarios WHERE id = ?');
$stmt->execute([$id]);
$nomeUsuario = $stmt->fetchColumn();

if ($nomeUsuario === false) {
    header('Location: login.php');
    exit;
}
