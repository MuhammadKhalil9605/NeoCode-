<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => Str::squish((string) $this->input('name', '')),
            'npm' => trim((string) $this->input('npm', '')),
            'username' => Str::lower(trim((string) $this->input('username', ''))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'npm' => ['required', 'string', 'regex:/^[0-9]{8,20}$/', Rule::unique(User::class, 'npm')],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:30',
                'regex:/^[a-z0-9](?:[a-z0-9._-]*[a-z0-9])?$/',
                Rule::unique(User::class, 'username'),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $password = (string) $value;

                    if (! preg_match('/[A-Z]/', $password)) {
                        $fail('Kata sandi harus memuat minimal 1 huruf besar.');
                    }

                    if (! preg_match('/[a-z]/', $password)) {
                        $fail('Kata sandi harus memuat minimal 1 huruf kecil.');
                    }

                    if (! preg_match('/\d/', $password)) {
                        $fail('Kata sandi harus memuat minimal 1 angka.');
                    }

                    if (! preg_match('/[^A-Za-z0-9\s]/', $password)) {
                        $fail('Kata sandi harus memuat minimal 1 simbol.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal terdiri dari 3 karakter.',
            'name.max' => 'Nama lengkap maksimal terdiri dari 100 karakter.',
            'name.regex' => 'Nama lengkap hanya boleh memuat huruf, spasi, titik, tanda petik tunggal, atau tanda hubung.',
            'npm.required' => 'NPM wajib diisi.',
            'npm.regex' => 'NPM harus terdiri dari 8 hingga 20 digit angka tanpa spasi.',
            'npm.unique' => 'NPM tersebut sudah terdaftar.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal terdiri dari 4 karakter.',
            'username.max' => 'Username maksimal terdiri dari 30 karakter.',
            'username.regex' => 'Username hanya boleh memuat huruf, angka, titik, garis bawah, atau tanda hubung, serta diawali dan diakhiri huruf atau angka.',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.max' => 'Kata sandi maksimal terdiri dari 72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai dengan kata sandi.',
        ];
    }
}
