<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'destination_id'    => ['required', 'integer', 'exists:destinations,id'],
            'title'             => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255'],
            'badge_text'        => ['nullable', 'string', 'max:100'],
            'image_path'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'duration_text'     => ['nullable', 'string', 'max:50'],
            'actual_price'      => ['nullable', 'numeric'],
            'offer_price'       => ['nullable', 'numeric'],
            'short_description' => ['nullable', 'string'],
            'inclusions'        => ['nullable', 'string'],
            'sort_order'        => ['nullable', 'integer'],
            'is_active'         => ['required', 'boolean'],
        ];
    }
}