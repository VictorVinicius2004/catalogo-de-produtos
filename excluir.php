<?php
require_once __DIR__ . '/conexao.php';
// Altere para true SOMENTE para testes locais, sem acesso de terceiros.
$testeLocal = false;
if (!$testeLocal) {
    require_once __DIR__ . '/verifica_login.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Método não permitido.');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf_exclusao']) || !hash_equals($_SESSION['csrf_exclusao'], $token)) {
    header('Location: index.php?msg=requisicao_invalida', true, 303);
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    header('Location: index.php?msg=id_invalido', true, 303);
    exit;
}

try {
    $consulta = $conexao->prepare('DELETE FROM produtos WHERE id = ?');
    $consulta->execute([$id]);
    $msg = $consulta->rowCount() === 1 ? 'excluido' : 'nao_encontrado';
} catch (PDOException $e) {
    error_log('Erro ao excluir produto: ' . $e->getMessage());
    $msg = 'erro_exclusao';
}
header('Location: index.php?msg=' . $msg, true, 303);
exit;
