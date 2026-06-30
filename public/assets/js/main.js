$(document).ready(function () {

    $('#cpf').mask('000.000.000-00');

    $('#telefone').mask('(00) 00000-0000');

    $('#placa').mask('AAA-0000');

    $('#formCliente').validate({
        rules: {
            nome:     { required: true, minlength: 3 },
            cpf:      { required: true, minlength: 14 },
            telefone: { required: true, minlength: 14 }
        },
        messages: {
            nome: {
                required:  "O nome é obrigatório.",
                minlength: "O nome deve ter pelo menos 3 caracteres."
            },
            cpf: {
                required:  "O CPF é obrigatório.",
                minlength: "CPF inválido."
            },
            telefone: {
                required:  "O telefone é obrigatório.",
                minlength: "Telefone inválido."
            }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });

    $('#formVeiculo').validate({
        rules: {
            modelo: { required: true },
            marca:  { required: true },
            ano:    { required: true, digits: true, min: 1900 },
            placa:  { required: true, minlength: 8 },
            status: { required: true }
        },
        messages: {
            modelo: { required: "O modelo é obrigatório." },
            marca:  { required: "A marca é obrigatória." },
            ano:    { required: "O ano é obrigatório.", digits: "Ano inválido.", min: "Ano inválido." },
            placa:  { required: "A placa é obrigatória.", minlength: "Placa inválida." },
            status: { required: "O status é obrigatório." }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });

    $('#formFuncionario').validate({
        rules: {
            nome:     { required: true, minlength: 3 },
            cpf:      { required: true, minlength: 14 },
            cargo:    { required: true },
            telefone: { required: true, minlength: 14 }
        },
        messages: {
            nome:     { required: "O nome é obrigatório.", minlength: "Mínimo 3 caracteres." },
            cpf:      { required: "O CPF é obrigatório.", minlength: "CPF inválido." },
            cargo:    { required: "O cargo é obrigatório." },
            telefone: { required: "O telefone é obrigatório.", minlength: "Telefone inválido." }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });

    $('#formAluguel').validate({
        rules: {
            id_cliente:     { required: true },
            id_veiculo:     { required: true },
            id_funcionario: { required: true },
            data_inicio:    { required: true },
            data_fim:       { required: true }
        },
        messages: {
            id_cliente:     { required: "Selecione um cliente." },
            id_veiculo:     { required: "Selecione um veículo." },
            id_funcionario: { required: "Selecione um funcionário." },
            data_inicio:    { required: "A data de início é obrigatória." },
            data_fim:       { required: "A data de fim é obrigatória." }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });

    $('#formPagamento').validate({
        rules: {
            id_aluguel:      { required: true },
            valor:           { required: true, number: true, min: 0.01 },
            data_pagamento:  { required: true },
            forma_pagamento: { required: true }
        },
        messages: {
            id_aluguel:      { required: "Selecione um aluguel." },
            valor:           { required: "O valor é obrigatório.", number: "Valor inválido.", min: "O valor deve ser maior que zero." },
            data_pagamento:  { required: "A data é obrigatória." },
            forma_pagamento: { required: "A forma de pagamento é obrigatória." }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });

});
