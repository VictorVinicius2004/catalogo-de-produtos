$(function () {
    $('#form-login').on('submit', function (e) {
        var valido = true;

        $('#email, #senha').each(function () {
            if ($.trim($(this).val()) === '') {
                $(this).addClass('is-invalid');
                valido = false;
            }
        });

        if (!valido) {
            e.preventDefault();
        }
    });

    $('#email, #senha').on('input', function () {
        $(this).removeClass('is-invalid');
    });
});
