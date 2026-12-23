    {{-- ========================================================= --}}
    {{-- SAVOL/VARIANT SHABLONLARI (question/option builder) --}}
    {{-- ========================================================= --}}
    <template id="qbQuestionTemplate">
        <div class="qb-question">
            <div class="qb-question-head">
                <span class="qb-question-num">{{ __('Savol') }}</span>
                <button type="button" class="qb-remove-question" title="{{ __("Savolni o'chirish") }}"><i class="bi bi-trash3"></i></button>
            </div>
            <div class="mb-12 field">
                <textarea class="text-control qb-question-text" rows="2" placeholder="{{ __('Savol matnini kiriting') }}" required></textarea>
            </div>
            <div class="mb-12 qb-image">
                <div class="qb-image-preview" hidden>
                    <img src="" alt="{{ __('Savol rasmi') }}">
                    <button type="button" class="qb-image-remove" title="{{ __('Rasmni olib tashlash') }}"><i class="bi bi-x-lg"></i></button>
                </div>
                <label class="qb-image-pick">
                    <i class="bi bi-image"></i> <span>{{ __("Rasm qo'shish") }}</span>
                    <input type="file" class="qb-image-input" accept="image/jpeg,image/png,image/gif,image/webp" hidden>
                </label>
                <span class="qb-image-hint">{{ __("JPG, PNG, GIF yoki WEBP — ko'pi bilan 2 MB") }}</span>
                <input type="hidden" class="qb-image-existing">
            </div>
            <div class="qb-options"></div>
            <button type="button" class="qb-add-option"><i class="bi bi-plus-lg"></i> {{ __("Variant qo'shish") }}</button>
        </div>
    </template>

    <template id="qbOptionTemplate">
        <div class="qb-option">
            <input type="radio" class="qb-option-radio" required>
            <input type="text" class="text-control qb-option-text" placeholder="{{ __('Variant matni') }}" required>
            <button type="button" class="qb-remove-option" title="{{ __("Variantni o'chirish") }}"><i class="bi bi-x-lg"></i></button>
        </div>
    </template>

    <template id="wqQuestionTemplate">
        <div class="wq-question">
            <div class="wq-question-head">
                <span class="wq-question-num">{{ __('Yozma savol') }}</span>
                <button type="button" class="wq-remove-question" title="{{ __("Savolni o'chirish") }}"><i class="bi bi-trash3"></i></button>
            </div>
            <div class="form-grid form-grid-wq">
                <div class="mb-12 field">
                    <textarea class="text-control wq-question-text" rows="2" placeholder="{{ __('Yozma savol matnini kiriting') }}" required></textarea>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('Maksimal ball') }}</label>
                    <input type="number" class="text-control wq-question-score" min="1" max="100" value="10">
                </div>
            </div>
        </div>
    </template>
