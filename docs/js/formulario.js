$(function () {
    const usuario = usuarioLogado();

    if (usuario === null) {
        return;
    }

    $('#nome-usuario').text('Olá, ' + usuario.nome);
    $('#sair').on('click', sair);

    const id = Number(new URLSearchParams(window.location.search).get('id'));
    const produtos = carregarProdutos();
    let produto = null;

    if (id) {
        produto = produtos.find(function (p) {
            return p.id === id;
        });

        if (!produto) {
            window.location.replace('produtos.html?msg=nao_encontrado');
            return;
        }

        document.title = 'Editar produto · BSI Informática';
        $('#titulo').text('Editar Produto');
        $('#salvar').text('Atualizar Produto');
        $('#nome').val(produto.nome);
        $('#categoria').val(produto.categoria);
        $('#preco').val(produto.preco);
        $('#quantidade').val(produto.quantidade);
        $('#descricao').val(produto.descricao);
    }

    function marcarErro($campo, texto) {
        $campo.addClass('is-invalid');
        $campo.next('.invalid-feedback').text(texto);
    }

    $('#form-produto').on('submit', function (e) {
        e.preventDefault();

        let erro = false;

        const $nome = $('#nome');
        const $categoria = $('#categoria');
        const $preco = $('#preco');
        const $quantidade = $('#quantidade');
        const $descricao = $('#descricao');

        $('.is-invalid').removeClass('is-invalid');

        if ($nome.val().trim() === '') {
            marcarErro($nome, 'É necessário informar o nome do produto!');
            erro = true;
        }

        if ($categoria.val() === '') {
            marcarErro($categoria, 'Selecione uma categoria!');
            erro = true;
        }

        const precoNmr = Number($preco.val().trim().replace(',', '.'));
        if ($preco.val().trim() === '' || Number.isNaN(precoNmr) || precoNmr <= 0) {
            marcarErro($preco, 'Digite um valor válido para preço!');
            erro = true;
        }

        const quantidadeNmr = Number($quantidade.val().trim());
        if ($quantidade.val().trim() === '' || !Number.isInteger(quantidadeNmr) || quantidadeNmr < 0) {
            marcarErro($quantidade, 'Digite uma quantidade de produtos válida!');
            erro = true;
        }

        if ($descricao.val().trim() === '') {
            marcarErro($descricao, 'Digite uma descrição para o produto!');
            erro = true;
        }

        if (erro) {
            return;
        }

        const dados = {
            nome: $nome.val().trim(),
            categoria: $categoria.val(),
            preco: precoNmr,
            quantidade: quantidadeNmr,
            descricao: $descricao.val().trim()
        };

        if (produto) {
            Object.assign(produto, dados);
        } else {
            const maiorId = produtos.reduce(function (maior, p) {
                return Math.max(maior, p.id);
            }, 0);
            dados.id = maiorId + 1;
            produtos.push(dados);
        }

        salvarProdutos(produtos);
        window.location.href = 'produtos.html?msg=' + (produto ? 'editado' : 'cadastrado');
    });

    $('#nome, #categoria, #preco, #quantidade, #descricao').on('input change', function () {
        $(this).removeClass('is-invalid');
    });
});
