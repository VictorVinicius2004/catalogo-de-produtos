<?php
require 'verifica_login.php';
require 'conexao.php';

$nome = '';
$categoria = '';
$preco = '';
$quantidade = '';
$descricao = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $quantidade = trim($_POST['quantidade'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    $precoNumero = filter_var(str_replace(',', '.', $preco), FILTER_VALIDATE_FLOAT);
    $quantidadeNumero = filter_var($quantidade, FILTER_VALIDATE_INT);

    if ($nome === '' || $categoria === '' || $preco === '' || $quantidade === '' || $descricao === '') {
        $erro = 'Todos os campos devem ser preenchidos!';
    } elseif ($precoNumero === false || $quantidadeNumero === false) {
        $erro = 'Digite apenas números para a quantidade e/ou preço!';
    } elseif ($precoNumero <= 0) {
        $erro = 'Digite apenas valores maiores que 0 para o preço do produto!';
    } elseif ($quantidadeNumero < 0) {
        $erro = 'Digite apenas valores positivos (ou 0) para quantidade!';
    }

    if ($erro === '') {
        $stmt = $conexao->prepare('INSERT INTO produtos (nome, categoria, preco, quantidade, descricao) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nome, $categoria, $precoNumero, $quantidadeNumero, $descricao]);

        header('Location: index.php?msg=cadastrado');
        exit;
    }
}

$tituloPagina = 'Cadastrar produto';
$scriptPagina = 'js/formulario.js';
require 'cabecalho.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Cadastrar Produto</h1>
            <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <?php if ($erro !== ''): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-4">
                <form method="post" action="cadastrar.php" novalidate>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="nome" class="form-label">Nome do Produto</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="categoria" class="form-label">Categoria</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" value="<?= htmlspecialchars($categoria) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="input-group has-validation">
                            <span class="input-group-text">Preço: R$</span>
                            <input type="number" step="0.01" min="0.01" class="form-control" id="preco" name="preco" value="<?= htmlspecialchars($preco) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="quantidade" class="form-label">Quantidade em Estoque</label>
                            <input type="number" step="1" min="0" class="form-control" id="quantidade" name="quantidade" value="<?= htmlspecialchars($quantidade) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= htmlspecialchars($descricao) ?></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Produto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'rodape.php'; ?>
