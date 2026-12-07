<?php
    $categorias = ['Informática', 'Áudio', 'Acessórios'];
?>

<form method="post" novalidate>
    <?php if (!empty($produto['id'])): ?>
        <input type="hidden" name="id" value="<?= (int)$produto['id'] ?>">
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-8">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" class="form-control" id="nome" name="nome" maxlength="100" value="<?= htmlspecialchars($nome) ?>">
            <div class="invalid-feedback"></div>
        </div>

        <div class="col-md-4">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-select" id="categoria" name="categoria">
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $opcao): ?>
                    <option value="<?= htmlspecialchars($opcao) ?>" <?= $categoria === $opcao ? 'selected' : '' ?>>
                        <?= htmlspecialchars($opcao) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"></div>
        </div>

        <div class="col-md-6">
            <label for="preco" class="form-label">Preço</label>
            <div class="input-group has-validation">
                <span class="input-group-text">R$</span>
                <input type="number" step="0.01" min="0.01" class="form-control" id="preco" name="preco" value="<?= htmlspecialchars($preco) ?>">
                <div class="invalid-feedback"></div>
            </div>
        </div>

        <div class="col-md-6">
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
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>