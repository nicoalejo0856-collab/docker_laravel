<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        return [
            'nombre' => $isUpdate ? 'sometimes|string|max:255' : 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => $isUpdate ? 'sometimes|numeric|min:0' : 'required|numeric|min:0',
            'inventario' => $isUpdate ? 'sometimes|integer|min:0' : 'required|integer|min:0',
        ];
    }
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del producto no puede exceder los 255 caracteres.',
            'descripcion.string' => 'La descripción del producto debe ser una cadena de texto.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio del producto debe ser un número.',
            'precio.min' => 'El precio del producto no puede ser negativo.',
            'inventario.required' => 'El inventario del producto es obligatorio.',
            'inventario.integer' => 'El inventario del producto debe ser un número entero.',
            'inventario.min' => 'El inventario del producto no puede ser negativo.',
        ];
    }
}
