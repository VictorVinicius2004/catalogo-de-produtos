<?php
$buscaAtual = $_GET['busca'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloPagina ?? 'Catálogo de produtos') ?> · BSI Informática</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>
<body>

<?php if (empty($semMenu)): ?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">BSI <span>INFORMÁTICA</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <form class="busca-navbar ms-lg-auto" method="get" action="index.php" role="search">
                <input class="form-control" type="search" name="busca"
                       value="<?= htmlspecialchars($buscaAtual) ?>"
                       placeholder="Buscar produto..." aria-label="Buscar produto">
                <button class="btn btn-primary" type="submit">Buscar</button>
            </form>

            <div class="menu-direita">
                <a href="cadastrar.php" class="btn btn-primary">+ Novo produto</a>
                <?php if (!empty($nomeUsuario)): ?>
                    <span class="navbar-text">Olá, <?= htmlspecialchars($nomeUsuario) ?></span>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="container conteudo">
