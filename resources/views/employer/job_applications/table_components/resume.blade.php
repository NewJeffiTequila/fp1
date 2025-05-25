@if (!$row->hasResumeAvailable)
    <a href="{{url('employer/resume-download', $row->id)}}" class="text-decoration-none" target="_blank">
     {{__('messages.common.download')}}
    </a>
@else
    {{__('messages.n/a')}}
@endif
