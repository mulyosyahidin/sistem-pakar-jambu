<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan validasi kustom
     */
    public function messages(): array
    {
        return [
            'password.min' => 'Password minimal :min karakter.',
            'file.image' => 'Foto profil harus berupa gambar.',
            'file.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'file.max' => 'Ukuran foto profil maksimal 2 MB.',
        ];
    }
}
