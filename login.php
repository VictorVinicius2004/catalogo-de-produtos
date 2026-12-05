<?php
require 'conexao.php';

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $conexao->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])){
        $id = $usuario['id'];
        $assinatura = hash_hmac('sha256', (string) $id, CHAVE_COOKIE);

        $opcoes = ['expires' => time() + 60 * 60 * 4, 'path' => '/', 'httponly' => true];
        setcookie('usuario_id', (string) $id, $opcoes);
        setcookie('assinatura', $assinatura, $opcoes);

        header('Location: index.php');
        exit;
    } else {
        $erro = 'Email ou senha incorretos!';
    }
}

$tituloPagina = 'Entrar';
$semMenu = true;
$scriptPagina = 'js/login.js';
require 'cabecalho.php';
?>

<div class="caixa-login">
    <div class="card cartao-login">

        <div class="card-body">
            <h1>Entrar</h1>
            <p class="texto-apoio">Acesse a área de produtos da loja.</p>

            <?php if ($erro !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form id="form-login" method="post" action="login.php" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="<?= htmlspecialchars($email) ?>" placeholder="voce@exemplo.com">
                    <div class="invalid-feedback">Informe seu e-mail.</div>
                </div>

                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="Sua senha">
                    <div class="invalid-feedback">Informe sua senha.</div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>
        </div>
    </div>
</div>

<?php require 'rodape.php'; ?>
