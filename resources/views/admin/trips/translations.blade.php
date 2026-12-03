<x-layouts.admin :title="'Translations · '.$trip->title">
    @php
        $flags = ['en' => '🇬🇧', 'de' => '🇩🇪', 'fr' => '🇫🇷', 'it' => '🇮🇹', 'es' => '🇪🇸'];
        $sourceContent = $source['content_data'];
        $lines = fn (array $items, string $key): string => collect($items)->map(fn ($item) => trim((string) ($item[$key] ?? '')))->filter()->implode("\n");
        $stopLines = fn (array $items): string => collect($items)->map(fn ($item) => trim((string) ($item['city'] ?? '')).' | '.trim((string) ($item['country'] ?? '')))->filter(fn ($line) => trim($line, ' |') !== '')->implode("\n");
        $sourceFields = [
            'title' => $source['title'], 'subtitle' => $source['subtitle'], 'summary' => $source['summary'], 'meta_title' => $source['meta_title'], 'meta_description' => $source['meta_description'],
            'overview' => $sourceContent['overview'] ?? '', 'countries' => $lines($sourceContent['countries'] ?? [], 'name'),
            'stops' => $stopLines($sourceContent['stops'] ?? []), 'itinerary' => $sourceContent['itinerary'] ?? '',
            'comfort_car' => $sourceContent['comfort_car'] ?? '', 'included_items' => $sourceContent['included_items'] ?? '', 'not_included_items' => $sourceContent['not_included_items'] ?? '',
        ];
        $overviewFields = ['title' => 'Title', 'subtitle' => 'Subtitle', 'summary' => 'Card summary', 'meta_title' => 'SEO title', 'meta_description' => 'SEO description'];
        $contentFields = ['overview' => 'Tour Overview', 'itinerary' => 'Tour Itinerary', 'comfort_car' => 'Your Travel Comfort', 'included_items' => "What's Included (One per line)", 'not_included_items' => 'Not Included (One per line)'];
        $translationValue = function (string $locale, string $field) use ($translations, $sourceFields, $lines, $stopLines): string {
            if ($locale === 'en') return (string) ($sourceFields[$field] ?? '');
            $content = $translations->get($locale)?->content_data ?? [];
            if ($field === 'countries') return $lines($content['countries'] ?? [], 'name');
            if ($field === 'stops') return $stopLines($content['stops'] ?? []);
            return (string) ($field === 'title' || $field === 'subtitle' || $field === 'summary' || $field === 'meta_title' || $field === 'meta_description' ? ($translations->get($locale)?->{$field} ?? '') : ($content[$field] ?? ''));
        };
    @endphp

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div><a href="{{ route('admin.trips.edit', $trip) }}" class="text-sm font-bold text-indigo-700">← Back to trip management</a><p class="mt-5 text-xs font-bold uppercase tracking-[.16em] text-indigo-600">Translation management</p><h1 class="mt-1 text-2xl font-bold text-slate-950">{{ $trip->title }}</h1></div>
        <span class="rounded-full bg-indigo-50 px-3 py-2 text-sm font-bold text-indigo-700">{{ count($languages) }} languages enabled</span>
    </div>

    <form method="POST" action="{{ route('admin.trips.translations.update', $trip) }}" data-translation-form>
        @csrf @method('PUT')
        <div class="mb-7 rounded-2xl border border-indigo-100 bg-indigo-50/50 p-4 sm:flex sm:items-center sm:justify-between sm:p-5">
            <div><p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">Translation sections</p><p class="mt-1 text-sm text-slate-500">Choose which trip content you want to translate.</p></div>
            <div class="mt-4 flex gap-2 sm:mt-0" role="tablist" aria-label="Translation sections">@foreach(['overview' => 'Overview', 'content' => 'Content'] as $section => $label)<button type="button" class="translation-section-tab rounded-xl border px-5 py-3 text-sm font-bold shadow-sm transition {{ $loop->first ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700' }}" data-section-tab="{{ $section }}">{{ $label }}</button>@endforeach</div>
        </div>

        @foreach(['overview' => $overviewFields, 'content' => $contentFields] as $section => $fields)
            <div class="{{ $section === 'content' ? 'hidden' : '' }} space-y-5" data-section-panel="{{ $section }}">
                @foreach($fields as $field => $label)
                    @php($rows = in_array($field, ['summary', 'overview', 'itinerary', 'included_items', 'not_included_items'], true) ? 4 : 2)
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-field-group="{{ $field }}">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4"><div><label class="font-bold text-slate-900">{{ $label }}</label><p class="mt-1 text-xs text-slate-500">English source and language-specific translation</p></div><span class="text-xs font-bold text-slate-400" data-field-status></span></div>
                        <div class="border-b border-slate-100 px-5 pt-4"><div class="flex flex-wrap gap-1" role="tablist" aria-label="{{ $label }} languages">@foreach($languages as $code => $language)@php($complete = trim((string) old("translations.$code.$field", $translationValue($code, $field))) !== '')<button type="button" class="relative min-w-16 rounded-t-lg border border-b-0 px-3 py-2 text-sm font-bold {{ $loop->first ? 'border-slate-200 bg-white text-indigo-700' : 'border-transparent text-slate-500 hover:border-slate-200 hover:bg-white' }}" data-field-locale-tab="{{ $code }}" data-complete="{{ $complete ? 'true' : 'false' }}">{{ $flags[$code] ?? '🌐' }} <span class="hidden sm:inline">{{ $language }}</span><span class="ml-1 inline-block w-4 text-center {{ $complete ? '!text-green-600' : '!text-transparent' }}" data-complete-check title="Translation complete" aria-label="Translation complete">✓</span></button>@endforeach</div></div>
                        <div class="p-5">
                            @foreach($languages as $code => $language)
                                @php($value = $translationValue($code, $field))
                                <div class="{{ $loop->first ? '' : 'hidden' }}" data-field-locale-panel="{{ $code }}">
                                    <div class="mb-3 flex items-center justify-between gap-3"><p class="text-xs font-bold uppercase tracking-[.14em] {{ $code === 'en' ? 'text-emerald-600' : 'text-indigo-600' }}">{{ $flags[$code] ?? '🌐' }} {{ $language }} @if($code === 'en')<span class="ml-1 rounded-full bg-emerald-50 px-2 py-1 text-[10px] text-emerald-700">Source</span>@endif</p>@if($code !== 'en')<button type="button" class="text-xs font-bold text-indigo-700 hover:text-indigo-900" data-copy-field="{{ $field }}" data-copy-locale="{{ $code }}">Copy English</button>@endif</div>
                                    @if($code === 'en')<textarea class="admin-input bg-slate-50" rows="{{ $rows }}" readonly>{{ $value }}</textarea>@else<textarea class="admin-input" name="translations[{{ $code }}][{{ $field }}]" data-translation-field="{{ $field }}" rows="{{ $rows }}">{{ old("translations.$code.$field", $value) }}</textarea>@endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endforeach

        <div class="mt-6 flex justify-end"><button class="admin-button">Save all translations</button></div>
    </form>

    <script>
        (() => {
            const source = @json($sourceFields);
            const setSection = section => { document.querySelectorAll('[data-section-tab]').forEach(tab => { const active = tab.dataset.sectionTab === section; tab.classList.toggle('translation-section-tab-active', active); tab.classList.toggle('border-indigo-600', active); tab.classList.toggle('bg-indigo-600', active); tab.classList.toggle('text-white', active); tab.classList.toggle('border-slate-200', !active); tab.classList.toggle('bg-white', !active); tab.classList.toggle('text-slate-700', !active); }); document.querySelectorAll('[data-section-panel]').forEach(panel => panel.classList.toggle('hidden', panel.dataset.sectionPanel !== section)); };
            document.querySelectorAll('[data-section-tab]').forEach(tab => tab.addEventListener('click', () => setSection(tab.dataset.sectionTab)));
            document.querySelectorAll('[data-field-group]').forEach(group => { const tabs = [...group.querySelectorAll('[data-field-locale-tab]')]; const panels = [...group.querySelectorAll('[data-field-locale-panel]')]; const refresh = () => panels.forEach(panel => { const input = panel.querySelector('[data-translation-field]'); if (!input) return; const tab = tabs.find(item => item.dataset.fieldLocaleTab === panel.dataset.fieldLocalePanel); if (tab) { const complete = input.value.trim() !== ''; tab.dataset.complete = complete ? 'true' : 'false'; tab.querySelector('[data-complete-check]')?.classList.toggle('!text-green-600', complete); tab.querySelector('[data-complete-check]')?.classList.toggle('!text-transparent', !complete); } }); tabs.forEach(tab => tab.addEventListener('click', () => { tabs.forEach(item => { const active = item === tab; item.classList.toggle('border-slate-200', active); item.classList.toggle('bg-white', active); item.classList.toggle('text-indigo-700', active); item.classList.toggle('border-transparent', !active); item.classList.toggle('text-slate-500', !active); }); panels.forEach(panel => panel.classList.toggle('hidden', panel.dataset.fieldLocalePanel !== tab.dataset.fieldLocaleTab)); })); group.querySelectorAll('[data-translation-field]').forEach(input => input.addEventListener('input', refresh)); refresh(); });
            document.querySelectorAll('[data-copy-field]').forEach(button => button.addEventListener('click', () => { const field = button.dataset.copyField, locale = button.dataset.copyLocale, panel = document.querySelector(`[data-field-group="${field}"] [data-field-locale-panel="${locale}"]`), input = panel?.querySelector('[data-translation-field]'); if (input) { input.value = source[field] ?? ''; input.dispatchEvent(new Event('input', { bubbles: true })); } }));
            let dirty = false; const form = document.querySelector('[data-translation-form]'); form?.addEventListener('input', () => { dirty = true; }); form?.addEventListener('submit', () => { dirty = false; }); window.addEventListener('beforeunload', event => { if (dirty) { event.preventDefault(); event.returnValue = ''; } });
        })();
    </script>
</x-layouts.admin>
