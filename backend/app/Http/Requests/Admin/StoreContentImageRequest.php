<?php

namespace App\Http\Requests\Admin;

use App\Models\EducationalContent;
use Illuminate\Foundation\Http\FormRequest;

class StoreContentImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $content = $this->route('content');

        if ($content instanceof EducationalContent) {
            return $this->user()?->can('update', $content) ?? false;
        }

        return $this->user()?->can('create', EducationalContent::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
