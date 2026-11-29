<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Validasi input nomor kode (awalan huruf + nomor) untuk model yang memakai trait HasKode.
 */
trait ValidatesKode
{
    /**
     * Susun field "kode" dari input "nomor", contoh: 5 => G05
     *
     * @param  class-string<Model>  $model
     */
    protected function susunKode(Request $request, string $model): void
    {
        $nomor = trim((string) $request->input('nomor'));

        $request->merge([
            'nomor' => $nomor,
            'kode' => ctype_digit($nomor) ? $model::formatKode((int) $nomor) : null,
        ]);
    }

    /**
     * Aturan validasi nomor & kode
     *
     * @param  class-string<Model>  $model
     */
    protected function aturanKode(string $model, ?Model $record = null): array
    {
        return [
            'nomor' => ['bail', 'required', 'numeric', 'digits_between:1,3', 'min:1'],
            'kode' => [
                'required',
                'string',
                'max:4',
                'regex:/^'.preg_quote($model::KODE_PREFIX, '/').'\d{2,3}$/',
                Rule::unique((new $model)->getTable(), 'kode')->ignore($record?->getKey()),
            ],
        ];
    }

    /**
     * Pesan validasi nomor & kode
     *
     * @param  class-string<Model>  $model
     */
    protected function pesanKode(string $model, string $label): array
    {
        return [
            'nomor.required' => "Nomor {$label} wajib diisi.",
            'nomor.numeric' => "Nomor {$label} hanya boleh berisi angka.",
            'nomor.digits_between' => "Nomor {$label} harus berupa angka 1 sampai 3 digit.",
            'nomor.min' => "Nomor {$label} minimal 1.",
            'kode.required' => "Kode {$label} tidak valid.",
            'kode.regex' => "Kode {$label} harus diawali \"".$model::KODE_PREFIX.'" diikuti nomor, contoh: '.$model::formatKode(1).'.',
            'kode.max' => "Kode {$label} maksimal 4 karakter.",
            'kode.unique' => "Kode :input sudah digunakan oleh {$label} lain.",
        ];
    }
}
