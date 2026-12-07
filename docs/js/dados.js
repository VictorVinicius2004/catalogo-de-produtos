const usuarios = [
    { nome: 'user da silva', email: 'user.silva@email.com', senha: '123456' },
    { nome: 'user de souza', email: 'souza@email.com', senha: '123456' }
];

const produtosIniciais = [
    { id: 1, nome: 'Mouse sem fio', categoria: 'Informática', preco: 79.90, quantidade: 10, descricao: 'Mouse óptico 1600 DPI.' },
    { id: 2, nome: 'Teclado mecânico', categoria: 'Informática', preco: 249.90, quantidade: 69, descricao: 'Teclado ABNT2 switch azul.' },
    { id: 3, nome: 'Fone de ouvido', categoria: 'Áudio', preco: 129.00, quantidade: 68, descricao: 'Fone com cancelamento de ruído.' },
    { id: 4, nome: 'Cabo HDMI 2m', categoria: 'Acessórios', preco: 29.90, quantidade: 67, descricao: 'Cabo HDMI 2.0 com suporte a 4K.' }
];

function carregarProdutos() {
    const salvos = localStorage.getItem('produtos');

    if (salvos === null) {
        salvarProdutos(produtosIniciais);
        return produtosIniciais.slice();
    }

    return JSON.parse(salvos);
}

function salvarProdutos(produtos) {
    localStorage.setItem('produtos', JSON.stringify(produtos));
}

function restaurarProdutos() {
    localStorage.removeItem('produtos');
}

function usuarioLogado() {
    const salvo = localStorage.getItem('usuarioLogado');
    return salvo === null ? null : JSON.parse(salvo);
}

function entrar(email, senha) {
    const usuario = usuarios.find(function (u) {
        return u.email === email && u.senha === senha;
    });

    if (!usuario) {
        return false;
    }

    localStorage.setItem('usuarioLogado', JSON.stringify({ nome: usuario.nome, email: usuario.email }));
    return true;
}

function sair() {
    localStorage.removeItem('usuarioLogado');
    window.location.replace('index.html');
}

function verificarLogin() {
    if (usuarioLogado() === null) {
        window.location.replace('index.html');
    }
}

function protegerPagina() {
    verificarLogin();
    window.addEventListener('pageshow', verificarLogin);
}

function formatarPreco(valor) {
    return 'R$ ' + Number(valor).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function plural(n, singular, varios) {
    return n + ' ' + (n === 1 ? singular : varios);
}
