$(document).ready(function(){
    $('form').on('submit', function(e){
        let erro = false;
        
        const $nome = $("#nome");
        const $categoria = $("#categoria");
        const $preco = $("#preco");
        const $quantidade = $("#quantidade");
        const $descricao = $("#descricao");

        if(($nome.val() || '').trim() === ''){
            $nome.addClass('is-invalid');
            erro = true;
            $nome.next(".invalid-feedback").text("É necessário informar o nome do produto!");
        }else{
            $nome.removeClass("is-invalid");
        }

        if(($categoria.val() ?? '').trim() === ''){
            $categoria.addClass('is-invalid');
            erro = true;
            $categoria.next(".invalid-feedback").text("Selecione uma categoria!")
        }else{
            $categoria.removeClass('is-invalid');
        }

        if(($descricao.val() ?? '').trim() === ''){
            $descricao.addClass('is-invalid');
            erro = true;
            $descricao.next(".invalid-feedback").text("Digite uma descrição para o produto!");
        }else{
            $descricao.removeClass('is-invalid');
        }

        const precoTxt = $preco.val().trim().replace(',','.');
        const precoNmr = Number(precoTxt);
        if(precoTxt === '' || Number.isNaN(precoNmr) || precoNmr <= 0){
            $preco.addClass('is-invalid');
            erro = true;
            $preco.next(".invalid-feedback").text("Digite um valor válido para preço!")
        }else{
            $preco.removeClass('is-invalid');
        }

        const quantidadeTxt = $quantidade.val().trim();
        const quantidadeNmr = Number(quantidadeTxt);

        if(quantidadeTxt === '' || !Number.isInteger(quantidadeNmr) || quantidadeNmr<0){
            $quantidade.addClass('is-invalid');
            $quantidade.next('.invalid-feedback').text('Digite uma quantidade de produtos válida!');
            erro = true;
        }else{
            $quantidade.removeClass('is-invalid');
        }
        
        if(erro){
            e.preventDefault();
        }
    });
    
    $("#preco, #quantidade, #categoria, #nome, #descricao").on('input change', function(){
            $(this).removeClass('is-invalid');
    });
});