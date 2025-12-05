<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StoreCourseRequest extends FormRequest
{
    public function authorize()
    {
        // Seuls admin/trainer peuvent créer — tu peux adapter
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'difficulty' => 'required|integer|min:1|max:10',
            'trainer_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'resource_url' => 'nullable|url',
        ];
    }
}
