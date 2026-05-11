<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Open to all — logged in or anonymous
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'exists:categories,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'representative_id' => ['nullable', 'exists:representatives,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'pole_number' => ['nullable', 'string', 'max:50'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'is_public' => ['boolean'],
            // Anonymous submitter details (only when not logged in)
            'submitter_name' => ['nullable', 'string', 'max:255'],
            'submitter_phone' => ['nullable', 'string', 'regex:/^[6-9]\d{9}$/', 'max:15'],
        ];
    }
}
