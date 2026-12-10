<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],

            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'icon'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'video' => ['nullable', 'mimes:mp4,webm', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus JPG, JPEG, PNG, atau WEBP.',
            'cover.max'   => 'Ukuran cover maksimal 2 MB.',
            'icon.image'  => 'Icon harus berupa gambar.',
            'icon.mimes'  => 'Icon harus JPG, JPEG, PNG, atau WEBP.',
            'icon.max'    => 'Ukuran icon maksimal 1 MB.',
            'video.mimes' => 'Video harus berformat MP4 atau WEBM.',
            'video.max'   => 'Ukuran video maksimal 20 MB.',
        ];
    }
}