listenChange('#countryId', function (){
    $.ajax({
        url: route('states-list'),
        type: 'get',
        dataType: 'json',
        data: { postal: $(this).val() },
        success: function (data) {
            $('#stateId').empty();
            if (data.data.length != 0) {
                $.each(data.data, function (i, v) {
                    $('#stateId').
                        append($('<option></option>').attr('value', i).text(v));
                });
            } else {
                $('#stateId').
                    append(
                        $('<option value=""></option>').text(Lang.get('js.select_state')));
            }
            $('#stateId').trigger('change');
        },
    });
})

listenChange('#countryId', function (){
    $.ajax({
        url: route('states-list'),
        type: 'get',
        dataType: 'json',
        data: { postal: $(this).val() }, // Provavelmente deveria ser 'country_id' e não 'postal' aqui, mas mantendo o que você passou
        success: function (data) {
            $('#stateId').empty();
            if (data.data.length != 0) {
                $.each(data.data, function (i, v) {
                    $('#stateId').append($('<option></option>').attr('value', i).text(v));
                });
            } else {
                $('#stateId').append($('<option value=""></option>').text(Lang.get('js.select_state')));
            }
            $('#stateId').trigger('change');
        },
    });
});

listenChange('#stateId', function (){
    $.ajax({
        url: route('cities-list'),
        type: 'get',
        dataType: 'json',
        data: {
            state: $(this).val(),
            country: $('#countryId').val(),
        },
        success: function (data) {
            $('#cityId').empty();
            if (data.data.length != 0) {
                $.each(data.data, function (i, v) {
                    $('#cityId').append($('<option></option>').attr('value', i).text(v));
                });
            } else {
                $('#cityId').append($('<option value=""></option>').text(Lang.get('js.select_city')));
            }
        },
    });
});

// *** ESTE É O BLOCO MAIS IMPORTANTE PARA AJUSTAR AGORA ***
listenChange('#countryId', function (){
    $.ajax({
        url: route('states-list'),
        type: 'get',
        dataType: 'json',
        data: { postal: $(this).val() },
        success: function (data) {
            $('#stateId').empty();
            if (data.data.length != 0) {
                $.each(data.data, function (i, v) {
                    $('#stateId').append($('<option></option>').attr('value', i).text(v));
                });
            } else {
                $('#stateId').append($('<option value=""></option>').text(Lang.get('js.select_state')));
            }
            $('#stateId').trigger('change');
        },
    });
});

listenChange('#stateId', function (){
    $.ajax({
        url: route('cities-list'),
        type: 'get',
        dataType: 'json',
        data: {
            state: $(this).val(),
            country: $('#countryId').val(),
        },
        success: function (data) {
            $('#cityId').empty();
            if (data.data.length != 0) {
                $.each(data.data, function (i, v) {
                    $('#cityId').append($('<option></option>').attr('value', i).text(v));
                });
            } else {
                $('#cityId').append($('<option value=""></option>').text(Lang.get('js.select_city')));
            }
        },
    });
});

// *** SCRIPT DE ACESSO PARA O PREENCHIMENTO DO CEP (AGORA SEM O CAMPO PAÍS) ***
listenChange('#cepInputId', function() {
    let cep = $(this).val().replace(/\D/g, '');

    // Limpa todos os campos de endereço, **REMOVIDO addressCountryId**
    $('#addressStreetId').val('');
    $('#addressNeighborhoodId').val('');
    $('#addressCityId').val('');
    $('#addressStateId').val('');
    $('#addressNumberId').val('');
    $('#addressComplementId').val('');

    if (cep.length === 8) {
        console.log('--- Início da Busca de CEP (via Proxy) ---');
        console.log('CEP digitado (limpo):', cep);

        $.ajax({
            url: route('viacep.proxy', { cep: cep }),
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (!data.erro) {
                    // Preenche os campos com os dados do ViaCEP, **REMOVIDO addressCountryId**
                    $('#addressStreetId').val(data.logradouro);
                    $('#addressNeighborhoodId').val(data.bairro);
                    $('#addressCityId').val(data.localidade);
                    $('#addressStateId').val(data.uf);
                    $('#addressNumberId').focus(); // Coloca o foco no campo número

                    console.log('Dados recebidos do Proxy e campos preenchidos:', data);

                } else {
                    displayErrorMessage('CEP não encontrado ou inválido.');
                    console.warn('Proxy da ViaCEP retornou erro para o CEP:', cep, data);
                    // Em caso de erro, limpa os campos, **REMOVIDO addressCountryId**
                    $('#addressStreetId').val('');
                    $('#addressNeighborhoodId').val('');
                    $('#addressCityId').val('');
                    $('#addressStateId').val('');
                    $('#addressNumberId').val('');
                    $('#addressComplementId').val('');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Erro na requisição AJAX para o Proxy da ViaCEP:', textStatus, errorThrown, jqXHR);
                displayErrorMessage('Erro ao buscar CEP (via proxy). Verifique a conexão ou o CEP digitado.');
                // Em caso de erro na requisição, limpa os campos, **REMOVIDO addressCountryId**
                $('#addressStreetId').val('');
                $('#addressNeighborhoodId').val('');
                $('#addressCityId').val('');
                $('#addressStateId').val('');
                $('#addressNumberId').val('');
                $('#addressComplementId').val('');
            }
        });
    } else if (cep.length > 0 && cep.length < 8) {
        displayErrorMessage('CEP incompleto. Digite 8 dígitos.');
    } else {
        console.log('Campo de CEP vazio. Limpando campos de endereço.');
    }
    console.log('--- Fim da Busca de CEP ---');
});
