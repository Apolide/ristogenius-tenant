<div class="content">
    @php
        $iconActions = [
            'submissions' => ['la-eye', 'icon_actions.submissions'],
            'add' => ['la-plus', 'icon_actions.add'],
            'edit' => ['la-pen', 'icon_actions.edit'],
            'delete' => ['la-trash', 'icon_actions.delete'],
            [$languageMeta[array_key_first($languageMeta)]['flag'] ?? '🌐', 'icon_actions.open_form'],
        ];
    @endphp
    <div class="main-content">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <h5 class="page-title">{{ __('marketing_forms.title') }}</h5>
            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['submissions']" :href="route('marketing.forms.submissions')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['add']" :href="route('marketing.forms.create')" class="ti-btn-info-full text-white" />
                <x-manage-icon-legend id="marketing-forms-icon-legend" :actions="$iconActions" />
            </div>
        </div>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <div class="box">
            <div class="box-body">
                <input wire:model.live.debounce.300ms="search" class="form-control mb-3" placeholder="{{ __('marketing_forms.search_forms') }}">
                <div class="table-responsive">
                    <table class="table table-bordered min-w-full">
                        <thead><tr><th>{{ __('marketing_forms.actions') }}</th><th>{{ __('marketing_forms.form_title') }}</th><th>{{ __('marketing_forms.type') }}</th><th>Link</th><th>{{ __('marketing_forms.status') }}</th></tr></thead>
                        <tbody>
                            @forelse ($forms as $form)
                                <tr>
                                    <td><div class="flex gap-3">
                                        <x-manage-icon-action :action="$iconActions['edit']" :href="route('marketing.forms.edit', $form)" class="bg-warning text-white" />
                                        @unless($form->isPrimaryBookingForm())
                                            <x-manage-icon-action :action="$iconActions['delete']" wire:click="delete('{{ $form->id }}')" wire:confirm="{{ __('marketing_forms.delete_the_form') }}" class="bg-danger text-white" />
                                        @endunless
                                    </div></td>
                                    <td>{{ $form->title() }}</td>
                                    <td>{{ $form->type }}</td>
                                    <td>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($form->enabled_languages as $language)
                                                @php($meta = $languageMeta[$language] ?? ['flag' => '🌐', 'label' => strtoupper($language)])
                                                <a href="{{ route('marketing.forms.public', ['language' => $language, 'form' => $form->slug]) }}" target="_blank" rel="noopener noreferrer"
                                                   class="ti-btn ti-btn-light ti-btn-sm manage-icon-action" title="{{ $meta['label'] }}" aria-label="{{ __('marketing_forms.open_form_in_language', ['language' => $meta['label']]) }}">
                                                    <span class="text-xl" aria-hidden="true">{{ $meta['flag'] }}</span>
                                                    <span class="manage-icon-label">{{ $meta['label'] }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>{{ $form->is_active ? __('marketing_forms.active') : __('marketing_forms.disabled') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">{{ __('marketing_forms.no_forms') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $forms->links() }}
            </div>
        </div>
    </div>
</div>
