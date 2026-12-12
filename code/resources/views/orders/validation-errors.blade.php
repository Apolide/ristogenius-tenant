@if($errors->any())<div class="o-error" role="alert">
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @if($url = request()->attributes->get('fiscalConflictLinks', [])[$error] ?? null)
            <a class="underline font-semibold" href="{{ $url }}">{{ __('fiscal.messages.view_blocking_document') }}</a>
        @endif
        @if($settingsUrl = request()->attributes->get('fiscalRecoveryLinks', [])[$error] ?? null)
            <a class="underline font-semibold" href="{{ $settingsUrl }}">{{ __('fiscal.settings.operations_to_verify') }}</a>
        @endif
    @endforeach
</div>@endif
