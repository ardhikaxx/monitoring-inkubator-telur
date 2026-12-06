<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation by normalizing whitespace on full name.
     */
    protected function prepareForValidation(): void
    {
        $rawName = (string) $this->input('nama_lengkap', '');
        $normalizedName = preg_replace('/\s+/', ' ', trim($rawName)) ?? '';

        $this->merge([
            'nama_lengkap' => $normalizedName,
            'pin' => (string) $this->input('pin', ''),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'pin' => ['required', 'string', 'regex:/^\d{4}$/'],
        ];
    }

    /**
     * Get custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
            'pin.required' => 'PIN keamanan wajib diisi.',
            'pin.regex' => 'PIN keamanan harus terdiri dari tepat 4 digit angka.',
        ];
    }

    /**
     * Get the normalized full name from the validated input.
     */
    public function normalizedNamaLengkap(): string
    {
        return (string) $this->validated('nama_lengkap');
    }

    /**
     * Get the 4-digit PIN string from the validated input.
     */
    public function pinValue(): string
    {
        return (string) $this->validated('pin');
    }

    /**
     * Get the rate-limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->normalizedNamaLengkap()).'|'.$this->ip()
        );
    }
}
