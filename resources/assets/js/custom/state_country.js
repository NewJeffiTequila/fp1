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

listenChange('#cepInputId', function() {
    $('#cepInputId').mask('00000-000');
    let cep = $(this).val().replace(/\D/g, '');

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
                
                    $('#addressStreetId').val(data.logradouro);
                    $('#addressNeighborhoodId').val(data.bairro);
                    $('#addressCityId').val(data.localidade);
                    $('#addressStateId').val(data.uf);
                    $('#addressNumberId').focus();

                    if (!data.logradouro || !data.bairro) {
                        $('#addressStreetId').prop('readonly', false);
                        $('#addressNeighborhoodId').prop('readonly', false);

                        // displayErrorMessage('Preencha o endereço manualmente. Parte dos dados não foram encontrados.');
                    } else {
                        $('#addressStreetId').prop('readonly', true);
                        $('#addressNeighborhoodId').prop('readonly', true);
                    }

                    console.log('Dados recebidos do Proxy e campos preenchidos:', data);

                } else {
                    displayErrorMessage('CEP não encontrado ou inválido.');
                    console.warn('Proxy da ViaCEP retornou erro para o CEP:', cep, data);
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

$('#cepSearchBtn').on('click', function () {
    $('#cepInputId').trigger('change');
});

