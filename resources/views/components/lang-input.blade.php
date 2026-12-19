@props([
    'label',           // Field label e.g. "Title"
    'name',            // Base field name e.g. "title"
    'value'    => '',  // English value
    'value_am' => '',  // Amharic value
    'value_ti' => '',  // Tigrinya value
    'type'     => 'input', // 'input' or 'textarea'
    'required' => false,
    'placeholder_en' => '',
    'placeholder_am' => '',
    'placeholder_ti' => '',
    'rows'     => 3,
    'id'       => null,
])
@php $uid = $id ?? ('li_'.str_replace([' ','[',']'], '_', $name).'_'.rand(100,999)); @endphp

<div class="lang-field-group">
    {{-- Label --}}
    <label class="block text-sm font-semibold text-slate-700 mb-2">
        {{ $label }}
        @if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>

    {{-- Language tabs --}}
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        {{-- Tab buttons --}}
        <div class="flex border-b border-slate-200 bg-slate-50">
            @foreach([
                ['en', '🇬🇧', 'EN', 'English'],
                ['am', '🇪🇹', 'አማ', 'Amharic'],
                ['ti', '🇪🇷', 'ትግ', 'Tigrinya'],
            ] as [$lang, $flag, $short, $full])
            <button type="button"
                    onclick="switchLangTab('{{ $uid }}', '{{ $lang }}')"
                    id="{{ $uid }}_btn_{{ $lang }}"
                    class="lang-tab-btn flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold transition-colors border-b-2
                           {{ $lang === 'en' ? 'border-blue-600 text-blue-700 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-white' }}">
                <span>{{ $flag }}</span>
                <span>{{ $short }}</span>
                <span class="hidden sm:inline text-slate-400 font-normal">{{ $full }}</span>
            </button>
            @endforeach
        </div>

        {{-- English --}}
        <div id="{{ $uid }}_tab_en" class="p-3">
            @if($type === 'textarea')
            <textarea name="{{ $name }}"
                      rows="{{ $rows }}"
                      placeholder="{{ $placeholder_en ?: $label . ' (English)' }}"
                      class="w-full text-sm focus:outline-none resize-none bg-transparent">{{ old($name, $value) }}</textarea>
            @else
            <input type="text"
                   name="{{ $name }}"
                   value="{{ old($name, $value) }}"
                   placeholder="{{ $placeholder_en ?: $label . ' (English)' }}"
                   class="w-full text-sm focus:outline-none bg-transparent">
            @endif
        </div>

        {{-- Amharic --}}
        <div id="{{ $uid }}_tab_am" class="p-3 hidden">
            @if($type === 'textarea')
            <textarea name="{{ $name }}_am"
                      rows="{{ $rows }}"
                      placeholder="{{ $placeholder_am ?: $label . ' (አማርኛ)' }}"
                      class="w-full text-sm focus:outline-none resize-none bg-transparent">{{ old($name.'_am', $value_am) }}</textarea>
            @else
            <input type="text"
                   name="{{ $name }}_am"
                   value="{{ old($name.'_am', $value_am) }}"
                   placeholder="{{ $placeholder_am ?: $label . ' (አማርኛ)' }}"
                   class="w-full text-sm focus:outline-none bg-transparent">
            @endif
        </div>

        {{-- Tigrinya --}}
        <div id="{{ $uid }}_tab_ti" class="p-3 hidden">
            @if($type === 'textarea')
            <textarea name="{{ $name }}_ti"
                      rows="{{ $rows }}"
                      placeholder="{{ $placeholder_ti ?: $label . ' (ትግርኛ)' }}"
                      class="w-full text-sm focus:outline-none resize-none bg-transparent">{{ old($name.'_ti', $value_ti) }}</textarea>
            @else
            <input type="text"
                   name="{{ $name }}_ti"
                   value="{{ old($name.'_ti', $value_ti) }}"
                   placeholder="{{ $placeholder_ti ?: $label . ' (ትግርኛ)' }}"
                   class="w-full text-sm focus:outline-none bg-transparent">
            @endif
        </div>
    </div>
</div>

<script>
function switchLangTab(uid, lang) {
    ['en','am','ti'].forEach(function(l) {
        var tab = document.getElementById(uid + '_tab_' + l);
        var btn = document.getElementById(uid + '_btn_' + l);
        if (!tab || !btn) return;
        if (l === lang) {
            tab.classList.remove('hidden');
            btn.classList.add('border-blue-600','text-blue-700','bg-white');
            btn.classList.remove('border-transparent','text-slate-500');
        } else {
            tab.classList.add('hidden');
            btn.classList.remove('border-blue-600','text-blue-700','bg-white');
            btn.classList.add('border-transparent','text-slate-500');
        }
    });
}
</script>
