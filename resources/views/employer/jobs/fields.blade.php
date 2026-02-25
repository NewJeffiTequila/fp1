<div class="row">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('reason_for_request', __('messages.job.reason_for_request') . ':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('reason_for_request', [
        'Novo Projeto' => 'Novo Projeto',
        'Manutenção' => 'Manutenção',
        'Suporte' => 'Suporte',
        'Outros' => 'Outros'
    ], null, [
        'id' => 'reason_for_request',
        'class' => 'form-select',
        'placeholder' => 'Selecione o motivo',
        'data-control' => 'select2',
        'required'
    ]) }}
    </div>

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_title', __('messages.job.job_title').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('job_title', null, ['class' => 'form-control','required', 'placeholder' => __('messages.job.job_title')]) }}
    </div> -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_title', __('messages.job.job_title').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('job_title', null, ['class' => 'form-control','required', 'placeholder' => __('messages.job.job_subtitle')]) }}
    </div>

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_type_id', __('messages.job.job_type').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('job_type_id', $data['jobType'],null, ['id'=>'jobTypeId','class' => 'form-select','placeholder' => __('messages.company.select_job_type'),'data-control'=>'select2','required']) }}
    </div>

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('position', __('messages.job.position').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('position',  null, ['id'=>'positionId','class' => 'form-control','placeholder' => __('messages.company.select_position'),'required', 'min' => 0, 'max' => 255, 'placeholder' => __('messages.job.position'), 'onkeyup' => 'if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,"")']) }}
    </div> -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('position', __('messages.job.position').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('position',  null, ['id'=>'positionId','class' => 'form-control','placeholder' => __('messages.company.select_position'),'required', 'min' => 0, 'max' => 255, 'placeholder' => __('messages.job.position_subtitle'), 'onkeyup' => 'if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,"")']) }}
    </div>




    <div class="col-xl-12 col-md-12 col-sm-12 mb-5">
        {{ Form::label('description', __('messages.job.description').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        <div id="details"></div>
        {{ Form::hidden('description', null, ['id' => 'job_desc']) }}
    </div>



    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('career_level_id', __('messages.job.career_level').':', ['class' => 'form-label']) }}
        {{ Form::select('career_level_id', $data['careerLevels'],null, ['id'=>'careerLevelsId','class' => 'form-select','data-control'=>'select2','placeholder' => __('messages.company.select_career_level')]) }}
    </div> -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('career_level_id', __('messages.job.career_level').':', ['class' => 'form-label']) }}
        {{ Form::select('career_level_id', $data['careerLevels'],null, ['id'=>'careerLevelsId','class' => 'form-select','data-control'=>'select2','placeholder' => __('messages.company.select_career_level')]) }}
    </div>

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('pcd_status', __('messages.job.pcd_status') . ':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('pcd_status', [
        'nao_elegivel' => 'Vaga não elegível para PCD',
        'apta' => 'Vaga apta à pessoas com deficiência',
        'exclusiva' => 'Vaga exclusiva para PCD'
    ], null, [
        'id' => 'pcd_status',
        'class' => 'form-select',
        'placeholder' => 'Selecione a elegibilidade PCD',
        'data-control' => 'select2',
        'required'
    ]) }}
    </div>


    <!--
    <div class="col-xl-12 col-md-6 col-sm-12 mb-5">
        {{ Form::label('key_responsibilities', __('messages.job.key_responsibilities') . ':', ['class' => 'form-label ']) }}<span
            class="required"></span>
        <div id="response"></div>
        {{ Form::hidden('key_responsibilities', null, ['id' => 'key_responsibilities']) }}
    </div> -->

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('no_preference', __('messages.candidate.gender').':', ['class' => 'form-label']) }}
        {{ Form::select('no_preference', $data['preference'], null, ['id'=>'preferenceId','class' => 'form-select','data-control'=>'select2','placeholder' => __('messages.company.select_gender')]) }}
    </div> -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_expiry_date', __('messages.job.job_expiry_date').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        <div class="input-group">
            <div class="input-group-text border-0">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <input type="text" name="job_expiry_date" id="availableAt" class="form-control expiryDatepicker  {{(getLoggedInUser()->theme_mode) ? 'bg-light' : 'bg-white'}}" autocomplete="off" value="{{isset($job->job_expiry_date) ? $job->job_expiry_date : null,}}" placeholder="{{__('messages.job.job_expiry_date')}}">
            {{-- {{ Form::text('job_expiry_date', isset($job->job_expiry_date) ? $job->job_expiry_date : null, ['class' => 'form-control expiryDatepicker', 'required', 'autocomplete' => 'off', 'placeholder' => __('messages.job.job_expiry_date')]) }}--}}
        </div>

    </div>
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('salary_from', __('messages.job.salary_from').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('salary_from', null, ['class' => 'form-control salary', 'id' => 'fromSalary', 'required', 'placeholder' => __('messages.job.salary_from')]) }}
    </div>
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('salary_to', __('messages.job.salary_to').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('salary_to', null, ['class' => 'form-control salary', 'id' => 'toSalary', 'required', 'placeholder' =>__('messages.job.salary_to')]) }}
        <span id="salaryToErrorMsg" class="text-danger"></span>
    </div>

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
    {{ Form::label('contract_type', __('messages.job.contract_type') . ':', ['class' => 'form-label']) }}
    <span class="required"></span>
    {{ Form::select('contract_type', [
        'clt' => __('messages.job.clt'),
        'pj' => __('messages.job.pj'),
        'estagio' => __('messages.job.estagio'),
        'temporario' => __('messages.job.temporario'),
        'freelancer' => __('messages.job.freelancer'),
        'aprendiz' => __('messages.job.aprendiz'),
    ], null, [
        'id' => 'contract_type',
        'class' => 'form-select',
        'placeholder' => __('messages.job.select_hiring_modality'),
        'data-control' => 'select2',
        'required'
    ]) }}
    </div> -->

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
    {{ Form::label('shift', __('messages.job.shift') . ':', ['class' => 'form-label']) }}
    <span class="nullable"></span>
    {{ Form::select('shift', [
        'diurno' => __('messages.job.diurno'),
        'noturno' => __('messages.job.noturno'),
        'madrugada' => __('messages.job.madrugada'),
    ], null, [
        'id' => 'shift',
        'class' => 'form-select',
        'placeholder' => __('messages.job.select_shift'),
        'data-control' => 'select2',
        'required'
    ]) }}
    </div> -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('area_of_activity', __('messages.job.area_of_activity') . ':', ['class' => 'form-label']) }}
        <span class="nullable"></span>
        {{ Form::select('area_of_activity', [
        'administration' => __('messages.job.administration'),
        'legal' => __('messages.job.legal'),
        'health' => __('messages.job.health'),
        'technology' => __('messages.job.technology'),
        'engineering' => __('messages.job.engineering'),
        'education' => __('messages.job.education'),
    ], null, [
        'id' => 'area_of_activity',
        'class' => 'form-select',
        'placeholder' => __('messages.job.select_area_of_activity'),
        'data-control' => 'select2',
        'required'
    ]) }}
    </div>


    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
    {{ Form::label('job_benefit', __('messages.job.job_benefit').':', ['class' => 'form-label']) }}
    {{Form::select('jobBenefit[]', $data['jobBenefits'], null, ['class' => 'form-select', 'id' => 'BenefitId', 'multiple' => true, 'data-control' => 'select2', 'data-placeholder' => 'Selecione os benefícios'])}}
    </div> -->



    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('work_format', __('messages.job.work_format') . ':', ['class' => 'form-label']) }}
        <span class="nullable"></span>
        {{ Form::select('work_format', [
        'in_personal' => __('messages.job.in_personal'),
        'remote' => __('messages.job.remote'),
        'hybrid' => __('messages.job.hybrid'),
    ], null, [
        'id' => 'work_format',
        'class' => 'form-select',
        'placeholder' => __('messages.job.select_work_format'),
        'data-control' => 'select2',
        'required'
    ]) }}
    </div>

    <div id="address-section" style="display: none;">
        <div class="row mt-5">

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('zip_code', __('messages.address.zip_code') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>

                <div class="input-group">
                    {{ Form::text('addresses[0][zip_code]', null, [
            'id' => 'cepInputId',
            'class' => 'form-control',
            'placeholder' => __('messages.address.zip_code'),
            'required',
            'maxlength' => 9
        ]) }}

                    <button type="button" class="btn btn-outline-secondary" id="manualCepBtn" title="Editar manualmente">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('street', __('messages.address.street') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>
                {{ Form::text('addresses[0][street]', null, [
                'id'=>'addressStreetId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.street') . ' (Rua, Avenida, etc.)',
                'readonly' => 'true',
                'required'
            ]) }}
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('number', __('messages.address.number') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>
                {{ Form::text('addresses[0][number]', null, [
                'id'=>'addressNumberId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.number'),
                'required'
            ]) }}
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('complement', __('messages.address.complement') . ':', ['class' => 'form-label']) }}
                {{ Form::text('addresses[0][complement]', null, [
                'id'=>'addressComplementId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.complement')
            ]) }}
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('neighborhood', __('messages.address.neighborhood') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>
                {{ Form::text('addresses[0][neighborhood]', null, [
                'id'=>'addressNeighborhoodId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.neighborhood'),
                'readonly' => 'true',
                'required'
            ]) }}
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('city_name', __('messages.address.city') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>
                {{ Form::text('addresses[0][city_name]', null, [
                'id'=>'addressCityId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.city'),
                'readonly' => 'readonly',
                'required'
            ]) }}
            </div>

            <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
                {{ Form::label('state_uf', __('messages.address.state') . ':', ['class' => 'form-label']) }}
                <span class="required"></span>
                {{ Form::text('addresses[0][state_uf]', null, [
                'id'=>'addressStateId',
                'class' => 'form-control',
                'placeholder' => __('messages.address.state'),
                'readonly' => 'readonly',
                'required',
                'maxlength' => 2
            ]) }}
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workplaceTypeSelect = document.getElementById('work_format');
            const addressSection = document.getElementById('address-section');

            const toggleAddressSection = () => {
                const selectedValue = workplaceTypeSelect.value;
                console.log('Valor selecionado:', selectedValue); // 👈 Pode remover depois de testar

                if (selectedValue === 'in_personal' || selectedValue === 'hybrid') {
                    addressSection.style.display = 'block';

                    addressSection.querySelectorAll('input, select').forEach(field => {
                        if (field.id !== 'addressComplementId') {
                            field.setAttribute('required', 'required');
                        }
                    });
                } else {
                    addressSection.style.display = 'none';

                    addressSection.querySelectorAll('input, select').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
            };

            if (workplaceTypeSelect) {
                // Ativa o listener padrão
                workplaceTypeSelect.addEventListener('change', toggleAddressSection);

                // Também ativa o do Select2, se estiver em uso
                if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                    $(workplaceTypeSelect).on('select2:select', toggleAddressSection);
                }

                // Executa ao carregar a página
                toggleAddressSection();
            }
        });
    </script>

    <!-- <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('currency_id', __('messages.job.currency').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('currency_id', $data['currencies'], null,
                ['id'=>'currencyId','class' => 'form-select','placeholder' => __('messages.company.select_currency'),'data-control'=>'select2','required']) }}
    </div> -->
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('salary_period_id', __('messages.job.salary_period').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('salary_period_id', $data['salaryPeriods'], null, ['id'=>'salaryPeriodsId','class' => 'form-select','placeholder' => __('messages.company.select_salary_period'),'data-control'=>'select2','required']) }}
    </div>
    <!-- <div class="col-xl-4 col-md-4 col-sm-12 mb-5">
        {{ Form::label('country', __('messages.company.country').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('country_id', $data['countries'], null, ['id'=>'countryId','class' => 'form-select','placeholder' => __('messages.company.select_country'),'data-control'=>'select2','required']) }}
    </div>
    <div class="col-xl-4 col-md-4 col-sm-12 mb-5">
        {{ Form::label('state', __('messages.company.state').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('state_id', [], null, ['id'=>'stateId','class' => 'form-select','placeholder' => __('messages.company.select_state'),'data-control'=>'select2','required']) }}
    </div>
    <div class="col-xl-4 col-md-4 col-sm-12 mb-5">
        {{ Form::label('city', __('messages.company.city').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('city_id', [], null, ['id'=>'cityId','class' => 'form-select','placeholder' => __('messages.company.select_city'),'data-control'=>'select2','required']) }}
    </div> -->

    <!-- Movido -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_category_id', __('messages.job_category.job_category').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('job_category_id', $data['jobCategory'],null, ['id'=>'jobCategoryId','class' => 'form-select','placeholder' => __('messages.company.select_job_category'),'data-control'=>'select2','required']) }}
    </div>

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('skill_id', __('messages.job.job_skill').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{Form::select('jobsSkill[]',$data['jobSkill'], null, ['class' => 'form-select','id'=>'SkillId','multiple'=>true,'data-control'=>'select2','required'])}}
    </div>

    <!-- Movido -->

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('job_shift_id', __('messages.job.job_shift').':', ['class' => 'form-label']) }}
        {{ Form::select('job_shift_id', $data['jobShift'], null, ['id'=>'jobShiftId','class' => 'form-select','data-control'=>'select2','placeholder' => __('messages.company.select_job_shift')]) }}
    </div>
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('tagId', __('messages.job_tag.show_job_tag').':', ['class' => 'form-label']) }}
        {{Form::select('jobTag[]',$data['jobTag'], null, ['class' => 'form-select','id'=>'tagId','data-control'=>'select2','multiple'=>true , 'placeholder' => __('messages.company.select_job_shift')])}}
    </div>
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('degree_level_id', __('messages.job.degree_level').':', ['class' => 'form-label']) }}
        {{ Form::select('degree_level_id', $data['requiredDegreeLevel'], null, ['id'=>'requiredDegreeLevelId','class' => 'form-select','data-control'=>'select2','placeholder' => __('messages.company.select_degree_level')]) }}
    </div>
    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('functional_area_id', __('messages.job.functional_area').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::select('functional_area_id', $data['functionalArea'], null, ['id'=>'functionalAreaId','class' => 'form-select','placeholder' => __('messages.company.select_functional_area'),'data-control'=>'select2','required']) }}
    </div>

    <div class="col-xl-6 col-md-6 col-sm-12 mb-5">
        {{ Form::label('experience', __('messages.job_experience.job_experience').':', ['class' => 'form-label']) }}
        <span class="required"></span>
        {{ Form::text('experience',  null, ['id'=>'experienceId','class' => 'form-control','placeholder' => __('messages.company.enter_experience_year'),'required', 'min' => 0, 'max' => 255, 'placeholder' => __('messages.job_experience.job_experience'), 'onkeyup' => 'if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,"")']) }}
    </div>
    <div class="col-xl-3 col-md-3 col-sm-12 mb-5">
        <label class="form-label">{{ __('messages.job.hide_salary').':' }}</label><br>
        <label class="form-check form-switch form-switch-sm {{ checkLanguageSession() == 'ar' ? 'float-end' : 'float-start' }}">
            <input type="checkbox" name="hide_salary" class="form-check-input"
                value="1"
                id="salary">
        </label>
    </div>
    <div class="col-xl-3 col-md-3 col-sm-12 mb-5">
        <label class="form-label">{{ __('messages.job.is_affirmative').':' }}</label><br>
        <label class="form-check form-switch form-switch-sm {{ checkLanguageSession() == 'ar' ? 'float-end' : 'float-start' }}">
            <input type="checkbox" name="is_affirmative" class="form-check-input"
                value="1"
                id="affirmative">
        </label>
    </div>
    <!-- Submit Field -->
    <div class="d-flex justify-content-end mt-5">
        <input name="saveAsDraft" type="hidden" value="" id="saveAsDraft">
        {{ Form::button(__('messages.common.save_as_draft'), ['type' => 'submit', 'name' => 'saveDraft', 'class' => 'btn btn-primary me-3 saveDraft','id' => 'saveDraft','value'=>'draft','data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> ".__('messages.common.process')]) }}
        {{ Form::button(__('messages.common.save'), ['type' => 'submit', 'name' => 'save', 'class' => 'btn btn-primary me-3','id' => 'jobsSaveBtn','data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> ".__('messages.common.process')]) }}
        <a href="{{ route('job.index') }}"
            class="btn btn-secondary me-2">{{__('messages.common.cancel')}}</a>
    </div>





</div>
