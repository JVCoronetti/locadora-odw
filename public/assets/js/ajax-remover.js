$(document).ready(function () {

    $('.form-remover-ajax').on('submit', function (e) {
        e.preventDefault();

        const form   = $(this);
        const url    = form.attr('action');
        const id     = form.data('id');
        const tipo   = form.data('tipo');
        const linha  = $('#linha-' + tipo + '-' + id);
        const modal  = form.closest('.modal');
        const botao  = form.find('button[type="submit"]');

        const textoOriginal = botao.html();
        botao.prop('disabled', true);
        botao.html('<span class="spinner-border spinner-border-sm"></span> Removendo...');

        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            return response.json().then(function (data) {
                return { status: response.status, body: data };
            });
        })
        .then(function (result) {

            const modalInstance = bootstrap.Modal.getInstance(modal[0]);
            if (modalInstance) modalInstance.hide();

            if (result.body.sucesso) {
    
                linha.fadeOut(300, function () {
                    linha.remove();
                });
                mostrarAlerta('success', result.body.mensagem);
            } else {
                mostrarAlerta('danger', result.body.mensagem);
            }
        })
        .catch(function () {
            const modalInstance = bootstrap.Modal.getInstance(modal[0]);
            if (modalInstance) modalInstance.hide();
            mostrarAlerta('danger', 'Erro de comunicação com o servidor. Tente novamente.');
        })
        .finally(function () {
            botao.prop('disabled', false);
            botao.html(textoOriginal);

            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css('padding-right', '');
        });
    });

    function mostrarAlerta(tipo, mensagem) {
        const icone = tipo === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        const alerta = $(
            '<div class="alert alert-' + tipo + ' alert-dismissible fade show" role="alert">' +
                '<i class="bi ' + icone + '"></i> ' + mensagem +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
            '</div>'
        );
        $('#alertContainer').append(alerta);

        setTimeout(function () {
            alerta.fadeOut(300, function () {
                alerta.remove();
            });
        }, 4000);
    }

});