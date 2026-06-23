<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
            'nombre' => 'nullable|string|max:150',
            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('productos', 'sku')->ignore($this->product?->id),
            ],
            'categoria' => 'nullable|string|max:100',
            'precio' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'activo' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.nullable' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del producto no debe exceder los 150 caracteres.',
            'sku.nullable' => 'El SKU del producto es obligatorio.',
            'sku.string' => 'El SKU del producto debe ser una cadena de texto.',
            'sku.max' => 'El SKU del producto no debe exceder los 50 caracteres.',
            'sku.unique' => 'El SKU del producto ya está en uso.',
            'categoria.nullable' => 'La categoría del producto es obligatoria.',
            'categoria.string' => 'La categoría del producto debe ser una cadena de texto.',
            'categoria.max' => 'La categoría del producto no debe exceder los 100 caracteres.',
            'precio.nullable' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio del producto debe ser un número.',
            'precio.min' => 'El precio del producto no puede ser negativo.',
            'stock.nullable' => 'El stock del producto es obligatorio.',
            'stock.integer' => 'El stock del producto debe ser un número entero.',
            'stock.min' => 'El stock del producto no puede ser negativo.',
            'activo.required' => 'El campo activo es obligatorio.',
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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'activo' => $this->boolean('activo'),
        ]);
    }
}
