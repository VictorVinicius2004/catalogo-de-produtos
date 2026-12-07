$(function () {
    $('#form-login').on('submit', function (e) {
        e.preventDefault();

        let valido = true;

        $('#email, #senha').each(function () {
            if ($.trim($(this).val()) === '') {
                $(this).addClass('is-invalid');
                valido = false;
            }
        });

        if (!valido) {
            return;
        }

        if (entrar($.trim($('#email').val()), $('#senha').val())) {
            window.location.href = 'produtos.html';
        } else {
            $('#erro').removeClass('d-none');
        }
    });

    $('#email, #senha').on('input', function () {
        $(this).removeClass('is-invalid');
    });
});
