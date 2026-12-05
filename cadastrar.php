<?php

declare(strict_types=1);

require_once "conexao.php";

class Produto{
    public $nome;
    public $categoria;
    public $preco;
    public $quantidade;
    public $descricao;

    public function __construct(){
        $this->nome = '';
        $this->categoria = '';
        $this->preco = '';
        $this->quantidade = '';
        $this->descricao = '';
    }
}

$produto = new Produto();

$mensagemErro = '';

function inserir_produto(PDO $conexao, Produto $produto){
    $consulta = $conexao->prepare("
        INSERT INTO produtos (nome, categoria, preco, quantidade, descricao)
            VALUES (:nome, :categoria, :preco, :quantidade, :descricao)
    ");

    $consulta->execute([
        ":nome" => $produto->nome,
        ":categoria" => $produto->categoria,
        ":preco" => $produto->preco,
        ":quantidade" => $produto->quantidade,
        ":descricao" => $produto->descricao
    ]);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $produto->nome = trim((string)($_POST['nome'] ?? ''));
    $produto->categoria = trim((string)($_POST['categoria'] ?? ''));
    $produto->preco = trim((string)($_POST['preco'] ?? ''));
    $produto->quantidade = trim((string)($_POST['quantidade'] ?? ''));
    $produto->descricao = trim((string)($_POST['descricao'] ?? ''));
    
    if($produto->nome === '' || $produto->categoria === '' || $produto->preco === '' || $produto->quantidade === '' || $produto->descricao === ''){
        $mensagemErro = "Todos os campos devem ser preenchidos!";
    }else{
        $produto->preco = str_replace(',','.', $produto->preco);
        $produto->preco = filter_var($produto->preco, FILTER_VALIDATE_FLOAT);

        $produto->quantidade = filter_var($produto->quantidade, FILTER_VALIDATE_INT);

        #Erros dos números
        if($produto->preco === false || $produto->quantidade === false){
            $mensagemErro = "Digite apenas números para a quantidade e/ou preço!";
        }

        if($produto->preco <= 0){
            $mensagemErro = "Digite apenas valores maiores que 0 para o preço do produto!";
        }

        if($produto->quantidade < 0){
            $mensagemErro = "Digite apenas valores positivos (ou 0) para quantidade!";
        }
    }

    if($mensagemErro === ''){
        try{
            inserir_produto($conexao, $produto);

            header('Location: index.php?sucesso=cadastrado');
            exit;
        }catch(PDOException $e){
            error_log("Falha ao adicionar item no banco de dados: ".$e->getMessage());
            http_response_code(500);
            exit("Erro ao conectar com o banco de dados!: ".$e->getMessage());
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>Cadastrar Produto - Catálogo da Loja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body class="bg-light">
    
    <nav class="navbar bg-dark navbar-dark navbar-expand-lg mb-5">
        <div class="container">
            <p class="navbar-brand fw-semibold" href="index.php">Catálogo da Loja</p>
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text text-light small">
                    <?= htmlspecialchars((string)$usuarioAutenticado['nome']) ?>
                </span>

                <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <div class="row justify-content-center">    

            <div class="col-8">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h1>Cadastrar Produto</h1>
                    <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
                </div>

                <?php if ($mensagemErro !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <li><?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border">
                    <div class="card-body p-4">
                        <form method="POST" action="cadastrar.php" novalidate>
                            <div class="row g-3">

                                <div class="col-md-8">
                                    <label for="nome" class="form-label">Nome do Produto</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nome"
                                        name="nome"
                                        value="<?=htmlspecialchars($produto->nome)?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="categoria" class="form-label">Categoria</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="categoria"
                                        name="categoria"
                                        value="<?=htmlspecialchars($produto->categoria)?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="preco" class="form-label">Preço</label>
                                    <input
                                        type="number"
                                        step="1"
                                        min="0"
                                        class="form-control"
                                        id="preco"
                                        name="preco"
                                        value="<?=htmlspecialchars($produto->preco)?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="quantidade" class="form-label">Quantidade em Estoque</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        class="form-control"
                                        id="quantidade"
                                        name="quantidade"
                                        value="<?=htmlspecialchars($produto->quantidade)?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-12">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea
                                        class="form-control"
                                        id="descricao"
                                        name="descricao"
                                        rows="4">
                                        <?=htmlspecialchars($produto->descricao)?>
                                    </textarea>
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
    </main>
</body>
</html>