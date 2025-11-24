<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KerusakanRequest extends FormRequest
{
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'id_barang' => 'required|exists:jenis_barang,id',
            'nip' => 'required|exists:pegawai,nip',
            'petugas_penerima' => 'required|string|max:255',
            'tanggal_lapor' => 'required|date|before_or_equal:today',
            'deskripsi_rusak' => 'required|string|min:10',
            'level' => 'required|in:ringan,sedang,berat',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        // Jika ini adalah update, tambahkan rules untuk field tambahan
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules = array_merge($rules, [
                'petugas_kembali' => 'nullable|string|max:255',
                'petugas_perbaikan' => 'nullable|string|max:255',
                'penanganan' => 'nullable|string',
                'status' => 'required|in:pending,dalam_perbaikan,selesai,tidak_dapat_diperbaiki',
            ]);
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'id_barang.required' => 'ID Barang harus dipilih',
            'id_barang.exists' => 'ID Barang tidak valid',
            'nip.required' => 'NIP harus dipilih',
            'nip.exists' => 'NIP tidak valid',
            'petugas_penerima.required' => 'Nama petugas penerima harus diisi',
            'tanggal_lapor.required' => 'Tanggal lapor harus diisi',
            'tanggal_lapor.date' => 'Format tanggal tidak valid',
            'tanggal_lapor.before_or_equal' => 'Tanggal lapor tidak boleh lebih dari hari ini',
            'deskripsi_rusak.required' => 'Deskripsi kerusakan harus diisi',
            'deskripsi_rusak.min' => 'Deskripsi kerusakan minimal 10 karakter',
            'level.required' => 'Level kerusakan harus dipilih',
            'level.in' => 'Level kerusakan tidak valid',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau GIF',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'id_barang' => 'ID Barang',
            'nip' => 'NIP',
            'petugas_penerima' => 'Petugas Penerima',
            'tanggal_lapor' => 'Tanggal Lapor',
            'deskripsi_rusak' => 'Deskripsi Kerusakan',
            'level' => 'Level Kerusakan',
            'gambar' => 'Gambar',
            'petugas_kembali' => 'Petugas Kembali',
            'petugas_perbaikan' => 'Petugas Perbaikan',
            'penanganan' => 'Penanganan',
            'status' => 'Status',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim whitespace dari string inputs
        if ($this->has('petugas_penerima')) {
            $this->merge([
                'petugas_penerima' => trim($this->petugas_penerima)
            ]);
        }

        if ($this->has('deskripsi_rusak')) {
            $this->merge([
                'deskripsi_rusak' => trim($this->deskripsi_rusak)
            ]);
        }

        if ($this->has('penanganan')) {
            $this->merge([
                'penanganan' => trim($this->penanganan)
            ]);
        }
    }
}