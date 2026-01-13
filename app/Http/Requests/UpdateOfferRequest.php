<?php

namespace App\Http\Requests;

use App\Domain\Offer\OfferState;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $offerId = $this->route('offerId');

        return [
            'name' => ['required', 'string', 'min:3', 'max:255', Rule::unique('offers', 'name')->ignore($offerId)],
            'slug' => ['required', 'string', 'min:3', 'max:255', Rule::unique('offers', 'slug')->ignore($offerId), 'regex:/^[a-z0-9-]+$/'],
            'description' => ['nullable', 'string', 'min:10', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,svg+xml', 'max:5120'],
            'state' => ['required', 'string', Rule::enum(OfferState::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de l\'offre est obligatoire.',
            'name.unique' => 'Une offre avec ce nom existe déjà.',
            'name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'slug.required' => 'L\'identifiant est obligatoire.',
            'slug.unique' => 'Cet identifiant existe déjà.',
            'slug.regex' => 'L\'identifiant doit contenir uniquement des lettres minuscules, chiffres et tirets.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'image.image' => 'Le fichier doit être une image valide.',
            'image.mimes' => 'L\'image doit être au format JPEG, PNG, WebP ou SVG.',
            'image.max' => 'L\'image ne peut pas dépasser 5 Mo.',
            'state.required' => 'L\'état de l\'offre est obligatoire.',
            'state.enum' => 'L\'état sélectionné n\'est pas valide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom de l\'offre',
            'slug' => 'identifiant',
            'description' => 'description',
            'image' => 'image',
            'state' => 'état',
        ];
    }
}
