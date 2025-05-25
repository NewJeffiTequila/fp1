<div class="col-lg-12 col-md-12">
{{--    @if(session()->has('message'))--}}
{{--        <div class="alert alert-success">--}}
{{--            {{ session('message') }}--}}
{{--        </div>  --}}
{{--    @endif--}}
    {{-- @if(count($appliedJobs) > 0 || $searchByAppliedJob != '' || $jobApplicationStatus != '') --}}
        <div class="row mb-3 justify-content-end" wire:ignore>
            <div class="col-md-3">
                {{ Form::select('job-application-status', $jobApplicationStatusArr, null, ['class' => 'form-control','id'=>'jobApplicationStatus','placeholder' => __('messages.common.all'), 'wire:model' => "jobApplicationStatus"]) }}
            </div>
            <div class="col-md-3">
                <input wire:model.debounce.100ms.live="searchByAppliedJob" type="search"
                       id="searchByAppliedJob"
                       placeholder="{{ __('web.job_menu.search_applied_job') }}"
                       class="form-control search-box-placeholder">
            </div>
        </div>
    {{-- @endif --}}
    @if(count($appliedJobs) > 0)
        <div class="content1 with-padding">
            <div class="row mt-5 position-relative">
                @foreach($appliedJobs as $appliedJob)
                   <div>
                       <div class="col-12 col-sm-6 col-md-6 col-xl-6 mb-4">
                           <div class="h-100 rounded card p-0 border-0 shadow-sm" style="background: #fff;">
                               {{-- Banner de status no topo --}}
                               @php
                                   $statusKey = strtolower(\App\Models\JobApplication::STATUS[$appliedJob->status]);
                                   $statusMap = [
                                       'applied' => ['text' => 'Candidatura enviada', 'class' => 'bg-primary text-white', 'icon' => 'fa-paper-plane'],
                                       'hired' => ['text' => 'Você foi contratado!', 'class' => 'bg-success text-white', 'icon' => 'fa-check-circle'],
                                       'declined' => ['text' => 'Você não avançou nesse processo', 'class' => 'bg-danger bg-opacity-10 text-danger', 'icon' => 'fa-times-circle'],
                                       'drafted' => ['text' => 'Rascunho', 'class' => 'bg-secondary text-white', 'icon' => 'fa-pencil-alt'],
                                       'ongoing' => ['text' => 'Em andamento', 'class' => 'bg-info text-white', 'icon' => 'fa-spinner'],
                                       'closed' => ['text' => 'Vaga encerrada pela empresa', 'class' => 'bg-secondary bg-opacity-75 text-white', 'icon' => 'fa-lock'],
                                   ];
                                   $statusData = $statusMap[$statusKey] ?? ['text' => ucfirst($statusKey), 'class' => 'bg-light', 'icon' => 'fa-info-circle'];
                               @endphp
                               <div class="rounded-top px-3 py-2 d-flex flex-column align-items-start {{ $statusData['class'] }}" style="min-height:40px;">
                                   @if($statusKey === 'ongoing' && !empty($appliedJob->jobStage))
                                       <span class="fw-normal" style="font-size:0.95rem;">Etapa do processo:</span>
                                       <span class="fw-bold" style="font-size:1.15rem;">{{ $appliedJob->jobStage->name }}</span>
                                   @else
                                       <span class="fw-bold" style="font-size:1rem;">
                                           <i class="fas {{ $statusData['icon'] }} me-2"></i>
                                           {{ $statusData['text'] }}
                                       </span>
                                   @endif
                               </div>
                               <div class="card-body p-4">
                                   <div class="d-flex align-items-center mb-3">
                                       @if(!empty($appliedJob->job->company->company_url))
                                           <img src="{{ $appliedJob->job->company->company_url }}" alt="Logo" style="width:40px;height:40px;object-fit:cover;border-radius:8px;margin-right:12px;">
                                       @else
                                           <div style="width:40px;height:40px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;margin-right:12px;">
                                               <i class="fas fa-building text-secondary"></i>
                                           </div>
                                       @endif
                                       <div>
                                           <div class="fw-bold text-primary mb-1" style="font-size:1.1rem;">{{ $appliedJob->job->company->user->full_name ?? '-' }}</div>
                                           <div class="text-muted" style="font-size:0.95rem;">{{ $appliedJob->job->company->industry->name ?? '' }}</div>
                                       </div>
                                   </div>
                                   <div class="mb-2">
                                       <a href="{{ route('front.job.details',$appliedJob->job->job_id) }}" target="_blank" class="fw-bold text-dark" style="font-size:1.15rem;">{{ $appliedJob->job->job_title }}</a>
                                   </div>
                                   <div class="mb-2 d-flex flex-wrap gap-2 align-items-center">
                                       @if($appliedJob->job->jobType)
                                           <span class="badge bg-secondary text-white">{{ $appliedJob->job->jobType->name }}</span>
                                       @endif
                                       @if($appliedJob->job->is_remote)
                                           <span class="badge bg-info text-white"><i class="fas fa-laptop-house me-1"></i>Remoto</span>
                                       @endif
                                       @if($appliedJob->job->is_pcd)
                                           <span class="badge bg-success text-white"><i class="fas fa-wheelchair me-1"></i>Pcd</span>
                                       @endif
                                   </div>
                                   <div class="mb-2 text-muted" style="font-size:0.98rem;">
                                       <i class="fas fa-map-marker-alt me-1"></i>
                                       {{ $appliedJob->job->city_name ?? 'Não informado' }}
                                       @if($appliedJob->job->is_remote)
                                           <span class="ms-2">| Remoto</span>
                                       @endif
                                   </div>
                                   <div class="mb-2 text-muted" style="font-size:0.98rem;">
                                       <i class="fas fa-calendar-alt me-1"></i>
                                       Aplicado em: {{ (!empty($appliedJob->created_at)) ? \Carbon\Carbon::parse($appliedJob->created_at)->translatedFormat('d M Y')  : __('messages.n/a') }}
                                   </div>
                                   <div class="mb-2 text-muted" style="font-size:0.98rem;">
                                       <i class="fas fa-money-bill-wave me-1"></i>
                                       {{ (!empty($appliedJob->expected_salary)) ? number_format($appliedJob->expected_salary)   : __('messages.n/a') }} {{ $appliedJob->job->currency->currency_icon ?? 'R$' }}
                                   </div>
                                   <div class="d-flex gap-2 mt-3">
                                       <button class="btn btn-primary btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#modalAndamento{{ $appliedJob->id }}"><i class="fas fa-tasks me-1"></i>Ver andamento</button>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <!-- Modal de andamento -->
                       <div class="modal fade" id="modalAndamento{{ $appliedJob->id }}" tabindex="-1" aria-labelledby="modalAndamentoLabel{{ $appliedJob->id }}" aria-hidden="true">
                           <div class="modal-dialog modal-lg modal-dialog-centered">
                               <div class="modal-content">
                                   <div class="modal-header">
                                       <h5 class="modal-title" id="modalAndamentoLabel{{ $appliedJob->id }}">Andamento da candidatura</h5>
                                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                   </div>
                                   <div class="modal-body">
                                       <h6 class="fw-bold mb-3">Vaga: {{ $appliedJob->job->job_title }}</h6>
                                       <p><strong>Status atual:</strong> <span class="badge bg-light-{{ \App\Models\JobApplication::STATUS_COLOR[$appliedJob->status] }} text-uppercase">{{ $statusData['text'] }}</span></p>
                                       @if($statusKey === 'ongoing' && !empty($appliedJob->jobStage))
                                           <p><strong>Etapa do processo:</strong> {{ $appliedJob->jobStage->name }}</p>
                                       @endif
                                       <p><strong>Empresa:</strong> {{ $appliedJob->job->company->user->full_name ?? '-' }}</p>
                                       <p><strong>Data de aplicação:</strong> {{ (!empty($appliedJob->created_at)) ? \Carbon\Carbon::parse($appliedJob->created_at)->translatedFormat('d M Y')  : __('messages.n/a') }}</p>
                                       <p><strong>Salário esperado:</strong> {{ (!empty($appliedJob->expected_salary)) ? number_format($appliedJob->expected_salary)   : __('messages.n/a') }} {{ $appliedJob->job->currency->currency_icon ?? 'R$' }}</p>
                                       <p><strong>Tipo de vaga:</strong> {{ $appliedJob->job->jobType->name ?? '-' }}</p>
                                       <p><strong>Localização:</strong> {{ $appliedJob->job->city_name ?? 'Não informado' }}</p>
                                       <hr>
                                       <p class="text-muted">Aqui você pode acompanhar o status da sua candidatura e outras informações relevantes. (Personalize este conteúdo conforme sua lógica de etapas/histórico)</p>
                                   </div>
                                   <div class="modal-footer">
                                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center my-2">
                @if($appliedJobs->count() > 0)
                    {{ $appliedJobs->links() }}
                @endif
            </div>
        </div>
    @else
        @if($searchByAppliedJob == null || empty($searchByAppliedJob))
        <div class="col-lg-12 col-md-12 d-flex justify-content-center my-9 job-titile">
            <h5>{{ __('messages.job.no_applied_job_found') }} </h5>
        </div>
        @else
        <div class="col-lg-12 col-md-12 d-flex justify-content-center my-9 job-titile">
            <h5>{{ __('messages.job.applies_job_not_found') }} </h5>
        </div>
        @endif
    @endif
</div>
