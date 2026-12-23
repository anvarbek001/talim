<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\PlainEmailAddress;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email:rfc,filter', new PlainEmailAddress,
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'teaching_subject' => ['nullable', 'string', 'max:120'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'telegram_url' => ['nullable', 'url:https', 'max:255', $this->hostRule(['t.me', 'telegram.me'])],
            'instagram_url' => ['nullable', 'url:https', 'max:255', $this->hostRule(['instagram.com'])],
            'youtube_url' => ['nullable', 'url:https', 'max:255', $this->hostRule(['youtube.com', 'youtu.be'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'telegram_url.url' => __('Telegram havolasi https:// bilan boshlanishi kerak.'),
            'instagram_url.url' => __('Instagram havolasi https:// bilan boshlanishi kerak.'),
            'youtube_url.url' => __('YouTube havolasi https:// bilan boshlanishi kerak.'),
            'experience_years.max' => __('Tajriba 60 yildan oshmasligi kerak.'),
        ];
    }

    /**
     * Havola faqat ko'rsatilgan sayt(lar)ga (yoki ularning www./m. subdomeniga) olib borishi kerak.
     *
     * @param  array<int, string>  $hosts
     */
    protected function hostRule(array $hosts): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($hosts): void {
            $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
            $host = preg_replace('/^(www\.|m\.)/', '', $host);

            if (! in_array($host, $hosts, true)) {
                $fail(__('Havola :site saytiga tegishli bo\'lishi kerak.', ['site' => $hosts[0]]));
            }
        };
    }
}
