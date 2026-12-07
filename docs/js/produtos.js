$(function () {
    const usuario = usuarioLogado();

    if (usuario === null) {
        return;
    }

    $('#nome-usuario').text('Olá, ' + usuario.nome);
    $('#sair').on('click', sair);

    const parametros = new URLSearchParams(window.location.search);
    const busca = (parametros.get('busca') || '').trim();
    const mensagens = {
        cadastrado: ['success', 'Produto cadastrado com sucesso.'],
        editado: ['success', 'Produto atualizado com sucesso.'],
        excluido: ['success', 'Produto excluído com sucesso.'],
        restaurado: ['success', 'Produtos de exemplo restaurados.'],
        nao_encontrado: ['warning', 'Produto não encontrado.']
    };
    const msg = mensagens[parametros.get('msg')];

    if (msg) {
        const alerta = $('<div class="alert alert-dismissible fade show" role="alert">').addClass('alert-' + msg[0]).text(msg[1]);
        alerta.append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>');
        $('#mensagem').append(alerta);
    }

    $('#busca').val(busca);

    const produtos = carregarProdutos();
    const termo = busca.toLowerCase();
    const encontrados = produtos
        .filter(function (p) {
            return p.nome.toLowerCase().includes(termo) || p.categoria.toLowerCase().includes(termo);
        })
        .sort(function (a, b) {
            return a.nome.localeCompare(b.nome, 'pt-BR');
        });

    $('#total').text(plural(produtos.length, 'produto', 'produtos') + ' no total');
    $('#exibindo').text('Exibindo ' + encontrados.length + ' de ' + plural(produtos.length, 'produto', 'produtos'));

    if (encontrados.length === 0) {
        $('#tabela').addClass('d-none');
        $('#vazio').removeClass('d-none').text(
            busca !== ''
                ? 'Nenhum produto encontrado para “' + busca + '”. Tente outro nome ou categoria.'
                : 'Nenhum produto cadastrado ainda. Use o botão “Cadastrar produto” para começar.'
        );
    }

    encontrados.forEach(function (p) {
        const linha = $('<tr>');
        linha.append($('<td class="fw-semibold">').text(p.nome));
        linha.append($('<td>').append($('<span class="badge">').text(p.categoria)));
        linha.append($('<td class="text-end text-nowrap">').text(formatarPreco(p.preco)));
        linha.append($('<td class="text-center">').text(p.quantidade));
        linha.append($('<td class="d-none d-lg-table-cell text-body-secondary">').text(p.descricao));

        const acoes = $('<td class="text-end text-nowrap">');
        acoes.append($('<a class="btn btn-sm btn-outline-primary">Editar</a>').attr('href', 'formulario.html?id=' + p.id));
        acoes.append(' ');
        acoes.append($('<button type="button" class="btn btn-sm btn-outline-danger btn-excluir">Excluir</button>').data('id', p.id).data('nome', p.nome));
        linha.append(acoes);

        $('#lista').append(linha);
    });

    const modal = document.getElementById('modalExclusao');
    let idExcluir = null;

    $('#lista').on('click', '.btn-excluir', function () {
        idExcluir = $(this).data('id');
        $('#nomeProduto').text($(this).data('nome'));
        bootstrap.Modal.getOrCreateInstance(modal).show();
    });

    $('#confirmarExclusao').on('click', function () {
        const restantes = carregarProdutos().filter(function (p) {
            return p.id !== idExcluir;
        });
        salvarProdutos(restantes);
        window.location.href = 'produtos.html?msg=excluido';
    });

    $('#restaurar').on('click', function () {
        if (confirm('Voltar para os produtos de exemplo? As alterações feitas serão perdidas.')) {
            restaurarProdutos();
            window.location.href = 'produtos.html?msg=restaurado';
        }
    });
});
