<?php
require 'verifica_login.php';
require 'conexao.php';

$mensagens = [
    'cadastrado' => 'Produto cadastrado com sucesso.',
    'editado'    => 'Produto atualizado com sucesso.',
    'excluido'   => 'Produto excluído com sucesso.',
];
$msg = $mensagens[$_GET['msg'] ?? ''] ?? '';

$busca = trim($_GET['busca'] ?? '');

$stmt = $conexao->prepare('SELECT id, nome, categoria, preco, quantidade, descricao FROM produtos WHERE nome LIKE ? OR categoria LIKE ? ORDER BY nome');
$stmt->execute(['%' . $busca . '%', '%' . $busca . '%']);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = $conexao->query('SELECT COUNT(*) FROM produtos')->fetchColumn();

$tituloPagina = 'Produtos';
require 'cabecalho.php';
?>

<div class="section-heading">
    <div>
        <div class="eyebrow">Gerenciamento de catálogo</div>
        <h1>Área de produtos</h1>
        <p>Gerencie os produtos cadastrados na sua loja.</p>
    </div>
    <a href="cadastrar.php" class="btn btn-primary new-product">+ Cadastrar produto</a>
</div>

<?php if ($msg !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-heading">
        <h2>Produtos cadastrados</h2>
        <span><?= $total ?> produto(s) no total</span>
    </div>

    <?php if ($busca !== ''): ?>
        <div class="busca-ativa">
            Resultados para “<?= htmlspecialchars($busca) ?>” · <a href="index.php">Limpar busca</a>
        </div>
    <?php endif; ?>

    <?php if (count($produtos) === 0): ?>
        <div class="estado-vazio">
            <?php if ($busca !== ''): ?>
                Nenhum produto encontrado para “<?= htmlspecialchars($busca) ?>”.
            <?php else: ?>
                Nenhum produto cadastrado ainda. Use o botão “Cadastrar produto” para começar.
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th class="text-end">Preço</th>
                        <th class="text-end">Qtd.</th>
                        <th class="d-none d-lg-table-cell">Descrição</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nome']) ?></td>
                            <td><span class="badge"><?= htmlspecialchars($p['categoria']) ?></span></td>
                            <td class="text-end text-nowrap">R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                            <td class="text-end"><?= $p['quantidade'] ?></td>
                            <td class="d-none d-lg-table-cell text-body-secondary"><?= htmlspecialchars($p['descricao'] ?? '') ?></td>
                            <td class="text-end text-nowrap">
                                <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="excluir.php" method="post" class="d-inline" onsubmit="return confirm('Excluir este produto?');">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="card-footer-custom">Exibindo <?= count($produtos) ?> de <?= $total ?> produto(s)</div>
</div>

<?php require 'rodape.php'; ?>
