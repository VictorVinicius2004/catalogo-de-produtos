<?php
require_once __DIR__ . '/conexao.php';
// Altere para true SOMENTE para testes locais, sem acesso de terceiros.
$testeLocal = false;
if (!$testeLocal) {
    require_once __DIR__ . '/verifica_login.php';
}

// Token para proteger o formulário de exclusão.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$_SESSION['csrf_exclusao'] ??= bin2hex(random_bytes(32));

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$busca = is_string($_GET['busca'] ?? null) ? trim($_GET['busca']) : '';

// Busca parcial por nome ou categoria.
if ($busca !== '') {
    $termo = '%' . strtr($busca, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    $consulta = $conexao->prepare(
        "SELECT id, nome, categoria, preco, quantidade, descricao FROM produtos
         WHERE nome LIKE ? ESCAPE '!' OR categoria LIKE ? ESCAPE '!' ORDER BY nome, id"
    );
    $consulta->execute([$termo, $termo]);
} else {
    $consulta = $conexao->query('SELECT id, nome, categoria, preco, quantidade, descricao FROM produtos ORDER BY nome, id');
}
$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);
$total = (int) $conexao->query('SELECT COUNT(*) FROM produtos')->fetchColumn();

// Aceita também o parâmetro usado pelo cadastrar.php atual.
$codigo = $_GET['msg'] ?? $_GET['sucesso'] ?? '';
$mensagens = [
    'cadastrado' => ['success', 'Produto cadastrado com sucesso.'],
    'editado' => ['success', 'Produto atualizado com sucesso.'],
    'atualizado' => ['success', 'Produto atualizado com sucesso.'],
    'excluido' => ['success', 'Produto excluído com sucesso.'],
    'nao_encontrado' => ['warning', 'Produto não encontrado.'],
    'id_invalido' => ['danger', 'Produto inválido.'],
    'requisicao_invalida' => ['danger', 'Solicitação inválida. Tente novamente.'],
    'erro_exclusao' => ['danger', 'Não foi possível excluir o produto.']
];
$msg = is_string($codigo) ? ($mensagens[$codigo] ?? null) : null;
$nomeUsuario = is_string($_COOKIE['usuario_nome'] ?? null) ? $_COOKIE['usuario_nome'] : 'Usuário';
function plural(int $n, string $singular, string $plural): string { return $n . ' ' . ($n === 1 ? $singular : $plural); }
$exibindo = count($produtos);
$totalGeral = $total;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --accent: #1769ad; --ink: #172333; --muted: #64748b; }
        * { box-sizing: border-box; }
        body.bg-body-tertiary { margin: 0; background: #f1f4f8 !important; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--ink); }
        .page-shell { min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: #101820 !important; padding: 18px 24px; border-bottom: 3px solid #287bb7; }
        .navbar .container { max-width: 1160px; padding: 0; }
        .navbar-brand { font-size: clamp(19px, 2.4vw, 27px); font-weight: 850 !important; letter-spacing: -.7px; color: #fff; }
        .navbar-brand span { color: #8cc9f2; }
        .navbar-text { font-size: 14px; font-weight: 500; padding: 0; }
        .navbar .btn { border-color: #607080; border-radius: 7px; padding: 7px 15px; }
        main.container { width: calc(100% - 48px); max-width: 1160px; padding: 48px 0 64px !important; margin: auto; }
        .section-heading { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 26px; }
        .eyebrow { color: var(--accent); font-size: 11px; font-weight: 750; letter-spacing: 1.6px; text-transform: uppercase; margin-bottom: 8px; }
        .section-heading h1 { font-size: clamp(26px, 3vw, 34px); font-weight: 750; letter-spacing: -1px; margin: 0 0 6px; }
        .section-heading p { font-size: 14px; color: var(--muted); margin: 0; }
        .new-product { display: inline-flex; align-items: center; gap: 9px; background: var(--accent); border-color: var(--accent); padding: 11px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; white-space: nowrap; }
        .card { border-radius: 12px; border: 1px solid #dce3eb; overflow: hidden; box-shadow: 0 5px 22px #20354c0a !important; }
        .card-heading { display:flex; justify-content: space-between; align-items:center; padding: 20px 24px; border-bottom: 1px solid #e3e8ef; }
        .card-heading h2 { font-size: 16px; font-weight: 700; margin: 0; }
        .card-heading span { color: var(--muted); font-size: 12px; }
        .search-bar { display: flex; align-items: center; gap: 10px; padding: 16px 24px; background: #fff; border-bottom: 1px solid #e3e8ef; }
        .search-field { position: relative; flex: 1; min-width: 0; }
        .search-field svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        .search-field input { padding: 10px 14px 10px 40px; font-size: 14px; border-color: #dce3eb; border-radius: 8px; }
        .search-bar .btn { padding: 10px 18px; font-size: 14px; font-weight: 600; border-radius: 8px; }
        .search-bar .btn-primary { background: var(--accent); border-color: var(--accent); }
        @media (max-width: 575px) { .search-bar { flex-wrap: wrap; padding: 14px 16px; } .search-field { flex-basis: 100%; } .search-bar .btn { flex: 1; } }
        .table { font-size: 14px; --bs-table-border-color: #e7ebf0; }
        .table th { font-size: 11px; text-transform: uppercase; letter-spacing: .6px; font-weight: 700; color: #546477; background: #f7f9fc; white-space: nowrap; }
        .table th, .table td { padding: 17px 14px; }
        .table th:first-child, .table td:first-child { padding-left: 24px; }
        .table th:last-child, .table td:last-child { padding-right: 24px; }
        .table td:first-child { font-weight: 650 !important; }
        .table td:nth-child(3) { font-variant-numeric: tabular-nums; font-weight: 600; }
        .table td:nth-child(5) { font-size: 13px; }
        .table .badge { background: #eaf1f8 !important; color: #365a7c !important; font-size: 11px; font-weight: 600; border-radius: 6px; padding: 6px 9px; }
        .table .btn { font-size: 12px; padding: 6px 10px; border-radius: 6px; font-weight: 500; }
        .table .btn + .btn, .table td form { margin-left: 4px; }
        .table tbody tr:last-child td { border-bottom: 0; }
        .card-footer-custom { border-top: 1px solid #e3e8ef; padding: 14px 24px; font-size: 12px; color: var(--muted); background: #fff; }
        .estado-vazio { padding: 48px 24px; text-align: center; color: var(--muted); font-size: 14px; }
        footer { text-align:center; color: var(--muted); font-size: 12px; padding: 20px; }
        @media (max-width: 575px) { .navbar { padding: 12px 16px; } .navbar-text { font-size: 12px; } .navbar .gap-3 { gap: 8px !important; } .navbar .btn { padding: 5px 9px; } main.container { width: calc(100% - 28px); padding: 30px 0 !important; } .section-heading { align-items: flex-start; flex-direction: column; } .new-product { width: 100%; justify-content:center; } .table { min-width: 540px; } .card-heading { padding: 16px; } .table th:first-child, .table td:first-child { padding-left: 16px; } }
    </style>
</head>
<body class="bg-body-tertiary">
<div class="page-shell">
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-semibold">BSI <span>INFORMÁTICA</span></span>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-light">Olá, <?= e($nomeUsuario) ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    <div class="section-heading">
        <div>
            <div class="eyebrow">Gerenciamento de catálogo</div>
            <h1>Área de produtos</h1>
            <p>Gerencie os produtos cadastrados na sua loja.</p>
        </div>
        <a href="cadastrar.php" class="btn btn-primary new-product"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>Cadastrar produto</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= e($msg[0]) ?> alert-dismissible fade show" role="alert">
            <?= e($msg[1]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-heading"><h2>Produtos cadastrados</h2><span><?= plural($totalGeral, 'produto', 'produtos') ?> no total</span></div>

        <form method="get" action="index.php" class="search-bar" role="search" aria-label="Buscar produtos">
            <div class="search-field">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
                <input type="search" name="busca" value="<?= e($busca) ?>" class="form-control" placeholder="Buscar por nome ou categoria..." aria-label="Buscar por nome ou categoria">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-outline-secondary">Limpar</a>
        </form>

        <?php if ($exibindo === 0): ?>
            <div class="estado-vazio">
                <?php if ($busca !== ''): ?>
                    Nenhum produto encontrado para “<?= e($busca) ?>”. Tente outro nome ou categoria.
                <?php else: ?>
                    Nenhum produto cadastrado ainda. Use o botão “Cadastrar produto” para começar.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produto</th>
                            <th scope="col">Categoria</th>
                            <th scope="col" class="text-end">Preço</th>
                            <th scope="col" class="text-center">Estoque</th>
                            <th scope="col" class="d-none d-lg-table-cell">Descrição</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td class="fw-medium"><?= e($p['nome']) ?></td>
                                <td><span class="badge text-bg-secondary"><?= e($p['categoria']) ?></span></td>
                                <td class="text-end text-nowrap">R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?></td>
                                <td class="text-center"><?= (int) $p['quantidade'] ?></td>
                                <td class="d-none d-lg-table-cell text-body-secondary"><?= e($p['descricao']) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-excluir" data-id="<?= (int) $p['id'] ?>" data-nome="<?= e($p['nome']) ?>">Excluir</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="card-footer-custom">Exibindo <?= $exibindo ?> de <?= plural($totalGeral, 'produto', 'produtos') ?></div>
    </div>
</main>
<footer>BSI Informática · Catálogo de produtos</footer>
</div>

<div class="modal fade" id="modalExclusao" tabindex="-1" aria-labelledby="tituloExclusao" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form method="post" action="excluir.php">
            <div class="modal-header"><h2 class="modal-title fs-5" id="tituloExclusao">Confirmar exclusão</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body">Deseja mesmo remover o produto <strong id="nomeProduto"></strong>?
                <input type="hidden" name="id" id="idProduto">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_exclusao']) ?>">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-danger">Excluir</button></div>
        </form>
    </div></div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/listagem.js"></script>
</body>
</html>
