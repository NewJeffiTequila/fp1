$(function() {

    function loadCandidateGeneralData() {
        if (!$('#birthDate').length && !$('#availableAt').length){
            return
        }
        $('#birthDate').flatpickr({
            format: 'YYYY-MM-DD',
            useCurrent: true,
            sideBySide: true,
            "locale": getLoggedInUserLang,
            maxDate: new Date(),
        });
        $('#availableAt').flatpickr({
            format: 'YYYY-MM-DD',
            useCurrent: false,
            sideBySide: true,
            "locale": getLoggedInUserLang,
            minDate: new Date(),
        });
        if ($('#candidateProfileUpdate').length){
            $('#salaryCurrencyId,#countryId,#stateId,#cityId,#maritalStatusId,#industryId,#careerLevelId,#functionalAreaId').select2({width: '100%'});
        }
        if ($('#skillId').length && $('#languageId').length) {
            $('#skillId').select2({width: '100%',placeholder: Lang.get('js.select_skill'),});
            $('#languageId').select2({width: '100%',placeholder: Lang.get('js.select_language'),});
        }
        setTimeout(function () {
            $('input[type=radio][name=immediate_available]').trigger('change');
        }, 300);
        $(document).on('change', '#profile', function () {
            let validFile = isValidFile($(this), '#validationErrors');
            if (validFile) {
                displayPhoto(this, '#profilePreview');
                $('.btnSave').prop('disabled', false);
            } else {
                $('.btnSave').prop('disabled', true);
            }
        });
        $('input[type=radio][name=immediate_available]').change(function () {
            let radioValue = $('input[name=\'immediate_available\']:checked').val();
            if (radioValue == 1) {
                $('.available-at').hide();
            } else {
                $('.available-at').show();
            }
        });
        $('#available').click(function () { radio(); });
        $('#not_available').click(function () { radio(); });
        function radio () {
            let radioValue = $('input[name=\'immediate_available\']:checked').val();
            if (radioValue == '0') {
                $('.available-at').show();
            } else {
                $('.available-at').hide();
            }
        }
    }
    loadCandidateGeneralData();

    // Ao carregar a tela, comportamento dinâmico dos campos de endereço
    var enderecoSalvo = $('#address').val();
    if (enderecoSalvo) {
        // Novo regex: Rua, Número – Bairro, Cidade – UF, CEP
        var regex = /^(.*?),\s*(\d+)\s*[–-]\s*(.*?),\s*(.*?)\s*[–-]\s*([A-Z]{2}),\s*(\d{5}-?\d{3})$/;
        var match = enderecoSalvo.match(regex);
        if (match) {
            $('#street').val(match[1] || '');
            $('#number').val(match[2] || '');
            $('#neighborhood').val(match[3] || '');
            $('#city').val(match[4] || '');
            $('#state').val(match[5] || '');
            $('#cep').val(match[6] || '');
        }
        $('#street, #number, #neighborhood, #city, #state, #cep').prop('disabled', false);
    } else {
        // Não há endereço salvo: só o CEP fica habilitado
        $('#street, #number, #neighborhood, #city, #state').prop('disabled', true);
        $('#cep').prop('disabled', false);
    }

    $(document).on('keyup', '#facebookUrl', function () { this.value = this.value.toLowerCase(); });
    $(document).on('keyup', '#twitterUrl', function () { this.value = this.value.toLowerCase(); });
    $(document).on('keyup', '#linkedInUrl', function () { this.value = this.value.toLowerCase(); });
    $(document).on('keyup', '#googlePlusUrl', function () { this.value = this.value.toLowerCase(); });
    $(document).on('keyup', '#pinterestUrl', function () { this.value = this.value.toLowerCase(); });

    $(document).on('submit', '#candidateProfileUpdate', function (e) {
        e.preventDefault();
        if ($('#error-msg').text() !== '') {
            $('#phoneNumber').focus();
            return false;
        }
        $('#candidateProfileUpdate').find('input:text:visible:first').focus();
        let facebookUrl = $('#facebookUrl').val();
        let twitterUrl = $('#twitterUrl').val();
        let linkedInUrl = $('#linkedInUrl').val();
        let googlePlusUrl = $('#googlePlusUrl').val();
        let pinterestUrl = $('#pinterestUrl').val();
        let facebookExp = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{3}\.)?)facebook.[a-z]{2,3}\/?.*/i);
        let twitterExp = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{3}\.)?)twitter\.[a-z]{2,3}\/?.*/i);
        let googlePlusExp = new RegExp(/^(https?:\/\/)?((w{3}\.)?)?(plus\.)?(google\.[a-z]{2,3})\/?(([a-zA-Z 0-9._])?).*/i);
        let linkedInExp = new RegExp(/^(https?:\/\/)?((w{3}\.)?)linkedin\.[a-z]{2,3}\/?.*/i);
        let pinterestExp = new RegExp(/^(https?:\/\/)?((w{3}\.)?)pinterest\.[a-z]{2,3}\/?.*/i);
        urlValidation(facebookUrl, facebookExp);
        urlValidation(twitterUrl, twitterExp);
        urlValidation(linkedInUrl, linkedInExp);
        urlValidation(googlePlusUrl, googlePlusExp);
        urlValidation(pinterestUrl, pinterestExp);
        if (!urlValidation(facebookUrl, facebookExp)) {
            displayErrorMessage(Lang.get('js.valid_facebook_url'));
            return false;
        }
        if (!urlValidation(twitterUrl, twitterExp)) {
            displayErrorMessage(Lang.get('js.valid_twitter_url'));
            return false;
        }
        if (!urlValidation(googlePlusUrl, googlePlusExp)) {
            displayErrorMessage(Lang.get('js.valid_google_plus_url'));
            return false;
        }
        if (!urlValidation(linkedInUrl, linkedInExp)) {
            displayErrorMessage(Lang.get('js.valid_linkedin_url'));
            return false;
        }
        if (!urlValidation(pinterestUrl, pinterestExp)) {
            displayErrorMessage(Lang.get('js.valid_pinterest_url'));
            return false;
        }
        // Monta o endereço completo
        var enderecoCompleto = '';
        var rua = $('#street').val() || '';
        var numero = $('#number').val() || '';
        var bairro = $('#neighborhood').val() || '';
        var cidade = $('#city').val() || '';
        var estado = $('#state').val() || '';
        var cep = $('#cep').val() || '';
        if (rua || numero || bairro || cidade || estado || cep) {
            enderecoCompleto = rua;
            if (numero) enderecoCompleto += ', ' + numero;
            if (bairro) enderecoCompleto += ' - ' + bairro;
            if (cidade) enderecoCompleto += ', ' + cidade;
            if (estado) enderecoCompleto += ' - ' + estado;
            if (cep) enderecoCompleto += ', ' + cep;
        }
        $('#address').val(enderecoCompleto);
        $('#candidateProfileUpdate')[0].submit();
        return true;
    });

    // Busca de endereço via ViaCEP
    $(document).on('click', '#buscarCep', function () {
        const cep = $('#cep').val().replace(/\D/g, '');
        console.log('Buscando CEP:', cep);
        if (cep.length !== 8) {
            alert('Informe um CEP válido!');
            return;
        }
        fetch('https://viacep.com.br/ws/' + cep + '/json/')
            .then(response => response.json())
            .then(data => {
                console.log('Resposta ViaCEP:', data);
                if (!('erro' in data)) {
                    $('#street').val(data.logradouro).prop('disabled', false);
                    $('#neighborhood').val(data.bairro).prop('disabled', false);
                    $('#city').val(data.localidade).prop('disabled', false);
                    $('#state').val(data.uf).prop('disabled', false);
                    $('#number').prop('disabled', false);
                    // Seleciona automaticamente o país como Brazil
                    $("#countryId option").filter(function() { return $(this).text().toLowerCase().includes('brazil'); }).prop('selected', true);
                    $('#countryId').prop('disabled', false).trigger('change');
                } else {
                    alert('CEP não encontrado!');
                }
            })
            .catch((error) => {
                alert('Erro ao buscar o CEP!');
                console.log('Erro ViaCEP:', error);
            });
    });

    // Habilita os campos se o usuário digitar um CEP válido manualmente
    $(document).on('blur', '#cep', function () {
        const cep = $(this).val().replace(/\D/g, '');
        if (cep.length === 8) {
            $('#street, #neighborhood, #city, #state, #number, #countryId').prop('disabled', false);
        }
    });
});
