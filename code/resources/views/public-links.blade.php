<x-layouts.app>
    <div class="content">
        <div class="main-content">
            <div class="page-header-breadcrumb mb-6">
                <h1 class="page-title text-[1.3125rem] font-medium">{{ __('interface.public_links') }}</h1>
            </div>
            @foreach ($sections as $heading => $items)
                <section class="box">
                    <div class="box-header">
                        <h2 class="box-title">{{ __($heading) }}</h2>
                    </div>
                    <ul class="box-body space-y-4">
                        @foreach ($items as $item)
                            <li class="flex flex-wrap items-center justify-between gap-3">
                                @if ($item['title'])
                                    <span class="font-medium break-words">{{ $item['title'] }}</span>
                                @endif
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($item['links'] as $code => $url)
                                        <div class="inline-flex items-center rounded-md border border-defaultborder" x-data="{ copied: false }">
                                            <a x-ref="link" href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center gap-2 px-3 py-2 text-primary" title="{{ $url }}">
                                                @if ($code)
                                                    <span aria-hidden="true">{{ $languages[$code]['flag'] }}</span>
                                                    {{ $languages[$code]['label'] }}
                                                @else
                                                    {{ parse_url($url, PHP_URL_HOST) }}
                                                @endif
                                                <i class="bx bx-link-external" aria-hidden="true"></i>
                                            </a>
                                            <button type="button" class="ti-btn ti-btn-icon ti-btn-light !mb-0"
                                                    aria-label="{{ __('room_settings.copy_link') }} {{ $item['title'] }} {{ $languages[$code]['label'] ?? '' }}"
                                                    title="{{ __('room_settings.copy_link') }}"
                                                    @click="async () => { try {
                                                        await navigator.clipboard.writeText($refs.link.href)
                                                        copied = true
                                                        setTimeout(() => copied = false, 1800)
                                                    } catch { window.prompt($el.title, $refs.link.href) } }">
                                                <i class="bx" :class="copied ? 'bx-check text-success' : 'bx-copy'" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.app>
