<?php

namespace App\Http\Requests\OnlineStoreManagement;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Enums\CooperativeNationalStatus;
use App\Enums\CooperativeScope;
use App\Models\UserType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductNationalStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->user_type_id === UserType::ADMIN;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'national_status' => [
                'required',
                Rule::enum(CooperativeNationalStatus::class)->only([
                    CooperativeNationalStatus::APPROVED,
                    CooperativeNationalStatus::REJECTED,
                ]),
            ],
            'national_reject_reason' => [
                'nullable',
                'required_if:national_status,'.CooperativeNationalStatus::REJECTED->value,
                'string',
                'max:500',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('national_status')) {
                return;
            }

            $product = $this->route('product');

            if ($product->cooperative_scope !== CooperativeScope::NATIONAL) {
                $validator->errors()->add('national_status', 'Only national products can be reviewed.');

                return;
            }

            // approved -> rejected and rejected -> approved only
            // (for_approval can go to either, and is never a valid target)
            if ($product->national_status?->value === $this->input('national_status')) {
                $validator->errors()->add(
                    'national_status',
                    'The product already has this national status.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'national_reject_reason.required_if' => 'A reason is required when rejecting a product.',
        ];
    }
}
