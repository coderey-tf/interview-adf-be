<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Sesuaikan jika pakai policy/role. Untuk mini project: allow all.
        return true;
    }

    public function rules(): array
    {
        return [
            'sku'   => ['required', 'string', 'max:255', 'unique:products,sku'],
            'name'  => ['required', 'string', 'max:255'],
            'stock' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required'   => 'SKU wajib diisi.',
            'sku.unique'     => 'SKU sudah digunakan.',
            'name.required'  => 'Nama produk wajib diisi.',
            'stock.integer'  => 'Stock harus berupa angka.',
            'stock.min'      => 'Stock minimal 0.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Jika stock tidak dikirim, set default 0 agar konsisten.
        if (!$this->has('stock')) {
            $this->merge(['stock' => 0]);
        }
    }
}
