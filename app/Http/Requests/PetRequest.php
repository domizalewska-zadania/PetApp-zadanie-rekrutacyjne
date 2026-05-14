<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:255'],
            'photoUrls'        => ['required', 'array'],
            'photoUrls.*'      => ['string', 'url'],

            'category'         => ['sometimes', 'array'],
            'category.id'      => ['required_with:category', 'integer'],
            'category.name'    => ['required_with:category', 'string', 'max:255'],

            'tags'             => ['sometimes', 'array'],
            'tags.*.id'        => ['required_with:tags', 'integer'],
            'tags.*.name'      => ['required_with:tags', 'string', 'max:255'],

            'status'           => ['sometimes', Rule::in(['available', 'pending',
                'sold'])],
        ];
    }

}
