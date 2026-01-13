<?php

namespace App\Http\Requests;

use App\Domain\Product\ProductState;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')->id;

        return [
            'offer_id' => ['required', 'integer', 'exists:offers,id'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', 'min:3', 'max:50', Rule::unique('products', 'sku')->ignore($productId)],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'state' => ['required', 'string', Rule::enum(ProductState::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'offer_id.required' => 'L\'offre est obligatoire.',
            'offer_id.exists' => 'L\'offre sélectionnée n\'existe pas.',
            'name.required' => 'Le nom du produit est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'sku.required' => 'Le SKU est obligatoire.',
            'sku.unique' => 'Ce SKU existe déjà.',
            'sku.min' => 'Le SKU doit contenir au moins 3 caractères.',
            'sku.max' => 'Le SKU ne peut pas dépasser 50 caractères.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre valide.',
            'price.min' => 'Le prix doit être supérieur ou égal à 0.',
            'price.max' => 'Le prix est trop élevé.',
            'state.required' => 'L\'état du produit est obligatoire.',
            'state.enum' => 'L\'état sélectionné n\'est pas valide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'offer_id' => 'offre',
            'name' => 'nom du produit',
            'sku' => 'SKU',
            'price' => 'prix',
            'state' => 'état',
        ];
    }
}
