<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKandidatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama'          => 'required|string|max:255',
            'jenisKelamin'  => 'required|in:L,P',
            'alamat'        => 'nullable|string',
            'email'         => 'nullable|email|unique:kandidats,email',
            'noHp'          => 'nullable|string|max:20',

            'skor'          => 'nullable|array',
            'skor.lama_kerja'       => 'nullable|numeric|min:0|max:100',
            'skor.prestasi_kerja'   => 'nullable|numeric|min:0|max:100',
            'skor.pendidikan'       => 'nullable|numeric|min:0|max:100',
            'skor.usia'             => 'nullable|numeric|min:0|max:100',
            'skor.wawancara'        => 'nullable|numeric|min:0|max:100',
            'skor.sikap_perilaku'   => 'nullable|numeric|min:0|max:100',
        ];
    }
}
