$(function () {
    const modal = document.getElementById('modalExclusao');
    $('.btn-excluir').on('click', function () {
        const id = $(this).data('id');
        const nome = $(this).attr('data-nome');
        $('#idProduto').val(id);
        $('#nomeProduto').text(nome);
        bootstrap.Modal.getOrCreateInstance(modal).show();
    });
    $(modal).on('hidden.bs.modal', function () {
        $('#idProduto').val('');
        $('#nomeProduto').text('');
    });
});
