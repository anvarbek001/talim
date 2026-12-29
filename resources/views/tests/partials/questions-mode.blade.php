@php
    $prefix = $prefix ?? 'default';
    $withBlocks = $withBlocks ?? false;
@endphp

{{-- ========================================================= --}}
{{-- SAVOLLAR REJIMI — "Qo'lda kiritish" / "Excel yuklash"       --}}
{{-- ========================================================= --}}
<div class="qmode-toggle" data-qmode-toggle>
    <button type="button" class="mode-btn active" data-mode="manual">{{ __("Qo'lda kiritish") }}</button>
    <button type="button" class="mode-btn" data-mode="excel">{{ __('Excel yuklash') }}</button>
</div>

<div class="qmode-panel" data-qmode-panel="manual">
    @if ($withBlocks)
        <div class="qb-block-hint">
            <div><strong>{{ __('1-blok') }}</strong> {{ __('— asosiy fan, 30 ta savol, savol boshiga 3.1 ball') }}</div>
            <div><strong>{{ __('2-blok') }}</strong> {{ __("— qo'shimcha fan, 30 ta savol, savol boshiga 2.1 ball") }}</div>
            <div><strong>{{ __('3-blok') }}</strong> {{ __('— majburiy fanlar (Ona tili, Matematika, Tarix), har biridan 10 tadan savol, savol boshiga 1.1 ball') }}</div>
        </div>
        <div class="qb-block-counts" data-qb-block-counts>
            <span data-count="block1">{{ __('1-blok: 0/30') }}</span>
            <span data-count="block2">{{ __('2-blok: 0/30') }}</span>
            <span data-count="ona_tili">{{ __('Ona tili: 0/10') }}</span>
            <span data-count="matematika">{{ __('Matematika: 0/10') }}</span>
            <span data-count="tarix">{{ __('Tarix: 0/10') }}</span>
        </div>
    @endif
    <div class="qb-list"></div>

    <button type="button" class="btn-ghost qb-add-question mb-16">
        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
    </button>
</div>

<div class="qmode-panel" data-qmode-panel="excel" style="display:none;">
    @if ($withBlocks)
        @php
            $excelSlots = [
                ['key' => 'block1', 'label' => __("1-blok — asosiy fan (30 ta savol)")],
                ['key' => 'block2', 'label' => __("2-blok — qo'shimcha fan (30 ta savol)")],
                ['key' => 'block3_ona_tili', 'label' => __('Ona tili (10 ta savol)')],
                ['key' => 'block3_matematika', 'label' => __('Matematika (10 ta savol)')],
                ['key' => 'block3_tarix', 'label' => __('Tarix (10 ta savol)')],
            ];
        @endphp
        <div class="field mb-16">
            <a href="{{ route('tests.questions-template') }}" class="template-link">
                <i class="bi bi-download"></i> {{ __('Excel shablonni yuklab olish') }}
            </a>
            <a href="{{ route('tests.questions-template-word') }}" class="template-link">
                <i class="bi bi-download"></i> {{ __('Word shablonni yuklab olish') }}
            </a>
            <div class="field-hint mb-12">
                {{ __('Excel ustunlari:') }} <strong>{{ __('savol') }}</strong>, <strong>{{ __('variant_1..variant_4') }}</strong>,
                <strong>{{ __('togri_variant') }}</strong> {{ __('(raqam 1-4, harf A-D yoki variant matni). Word faylida esa savol "1. Savol matni?" ko\'rinishida,') }}
                variantlar "A) matn" ko'rinishida yoziladi — to'g'ri variant oxiriga <strong>*</strong> {{ __("belgisi qo'yiladi.") }} {{ __("Rasm qo'shish: Word'da rasmni savol matni bilan variantlar orasiga, Excel'da savol qatoriga joylang (har savolga bittadan).") }}
                {{ __("Har bir blok/fan uchun alohida fayl yuklang — fayldagi savollar soni ko'rsatilgan miqdorga aniq mos kelishi kerak.") }}
            </div>
            @foreach ($excelSlots as $slot)
                <div class="mb-12">
                    <label class="field-label">{{ $slot['label'] }}</label>
                    <label class="dropzone" id="{{ $prefix }}_{{ $slot['key'] }}_dropzone" for="{{ $prefix }}_{{ $slot['key'] }}_questions_file">
                        <div class="dropzone-icon"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                        <div class="dropzone-text">{{ __('Excel yoki Word faylni shu yerga tashlang yoki') }} <span>{{ __('tanlash uchun bosing') }}</span></div>
                        <div class="dropzone-hint">{{ __('XLSX, XLS yoki DOCX — maksimal 5 MB') }}</div>
                        <input type="file" name="{{ $slot['key'] }}_questions_file" id="{{ $prefix }}_{{ $slot['key'] }}_questions_file" accept=".xlsx,.xls,.docx" hidden>
                    </label>
                    <div class="file-list" id="{{ $prefix }}_{{ $slot['key'] }}_file_list"></div>
                </div>
            @endforeach
        </div>
    @else
        <div class="field mb-16">
            <label class="field-label">{{ __('Savollar fayli') }}</label>
            <a href="{{ route('tests.questions-template') }}" class="template-link">
                <i class="bi bi-download"></i> {{ __('Excel shablonni yuklab olish') }}
            </a>
            <a href="{{ route('tests.questions-template-word') }}" class="template-link">
                <i class="bi bi-download"></i> {{ __('Word shablonni yuklab olish') }}
            </a>
            <label class="dropzone" id="{{ $prefix }}_dropzone" for="{{ $prefix }}_questions_file">
                <div class="dropzone-icon"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                <div class="dropzone-text">{{ __('Excel yoki Word faylni shu yerga tashlang yoki') }} <span>{{ __('tanlash uchun bosing') }}</span></div>
                <div class="dropzone-hint">{{ __('XLSX, XLS yoki DOCX — maksimal 5 MB') }}</div>
                <input type="file" name="questions_file" id="{{ $prefix }}_questions_file" accept=".xlsx,.xls,.docx" hidden>
            </label>
            <div class="file-list" id="{{ $prefix }}_file_list"></div>
            <div class="field-hint">
                {{ __('Excel ustunlari:') }} <strong>{{ __('savol') }}</strong>, <strong>{{ __('variant_1..variant_4') }}</strong>,
                <strong>{{ __('togri_variant') }}</strong> {{ __('(raqam 1-4, harf A-D yoki variant matni). Word faylida esa savol "1. Savol matni?" ko\'rinishida,') }}
                variantlar "A) matn" ko'rinishida yoziladi — to'g'ri variant oxiriga <strong>*</strong> {{ __("belgisi qo'yiladi.") }} {{ __("Rasm qo'shish: Word'da rasmni savol matni bilan variantlar orasiga, Excel'da savol qatoriga joylang (har savolga bittadan).") }}
            </div>
        </div>
    @endif
</div>

<script>
    (function() {
        document.addEventListener('DOMContentLoaded', function() {
            @if ($withBlocks)
                ['block1', 'block2', 'block3_ona_tili', 'block3_matematika', 'block3_tarix'].forEach(function(key) {
                    window.initQuestionsDropzone && window.initQuestionsDropzone('{{ $prefix }}_' + key);
                });
            @else
                window.initQuestionsDropzone && window.initQuestionsDropzone('{{ $prefix }}');
            @endif
        });
    })();
</script>
