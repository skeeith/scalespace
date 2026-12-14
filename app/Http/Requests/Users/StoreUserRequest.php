<?php

namespace App\Http\Requests\Users;

use App\Models\Branch;
use App\Models\Warehouse;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public const ALLOWED_USERABLE_FROM_TYPES = [
        Warehouse::class,
        Branch::class,
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'userable_from_type' => [
                'nullable',
                'string',
                Rule::in(self::ALLOWED_USERABLE_FROM_TYPES),
            ],
            'userable_from_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(fn() => filled($this->input('userable_from_type'))),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $modelClass = $this->input('userable_from_type');

                    if (
                        ! is_string($modelClass)
                        || ! in_array($modelClass, self::ALLOWED_USERABLE_FROM_TYPES, true)
                        || ! is_subclass_of($modelClass, Model::class)
                    ) {
                        $fail('The selected location type is invalid.');
                        return;
                    }

                    /** @var class-string<Model> $modelClass */
                    $model = new $modelClass();
                    $exists = $model->newQuery()
                        ->whereKey($value)
                        ->exists();

                    if (! $exists) {
                        $fail('The selected location does not exist for the chosen type.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'security_pin' => ['required', 'confirmed', 'digits:6'],
            'mobile_number' => ['nullable', 'string', 'regex:/^(\+639|09)\d{9}$/'],
            'telephone_number' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'zip_code' => ['nullable', 'digits:4'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'userable_from_type.in' => 'The selected location type must be either Warehouse or Branch.',
            'userable_from_id.required_if' => 'Please select a location when a location type is chosen.',
            'mobile_number.regex' => 'Enter a valid Philippine mobile number (e.g., 09171234567 or +639171234567).',
            'zip_code.digits' => 'The zip code must be 4 digits.',
            'security_pin.digits' => 'The security PIN must be 6 digits.',
        ];
    }
}
