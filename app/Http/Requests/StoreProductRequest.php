<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:150',
            'sku' => 'required|string|max:50|unique:productos',
            'categoria' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ];


    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del producto no debe exceder los 150 caracteres.',
            'sku.required' => 'El SKU del producto es obligatorio.',
            'sku.string' => 'El SKU del producto debe ser una cadena de texto.',
            'sku.max' => 'El SKU del producto no debe exceder los 50 caracteres.',
            'sku.unique' => 'El SKU del producto ya está en uso.',
            'categoria.required' => 'La categoría del producto es obligatoria.',
            'categoria.string' => 'La categoría del producto debe ser una cadena de texto.',
            'categoria.max' => 'La categoría del producto no debe exceder los 100 caracteres.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio del producto debe ser un número.',
            'precio.min' => 'El precio del producto no puede ser negativo.',
            'precio.max' => 'El precio del producto no puede exceder 999999.99.',
            'stock.required' => 'El stock del producto es obligatorio.',
            'stock.integer' => 'El stock del producto debe ser un número entero.',
            'stock.min' => 'El stock del producto no puede ser negativo.',
            'activo.boolean' => 'El campo activo debe ser verdadero o falso.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre del producto',
            'sku' => 'SKU del producto',
            'categoria' => 'categoría del producto',
            'precio' => 'precio del producto',
            'stock' => 'stock del producto',
            'activo' => 'estado activo del producto',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'activo' => $this->boolean('activo')?? true,
        ]);
    }
}
