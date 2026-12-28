<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $media = $this->route('media');

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            return [
                'title' => [
                    'sometimes',
                    'string',
                    'max:255',
                    Rule::unique('media', 'title')->ignore($media),
                ],
                'type' => 'sometimes|in:series,movie',
                'genre' => 'sometimes|string|max:100',
                'release_year' => 'sometimes|integer|min:1900|max:2100',
                'total_episodes' => 'sometimes|nullable|integer|min:1',
                'duration_minutes' => 'sometimes|nullable|integer|min:1',
                'thumbnail_path' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            ];
        }

        return [
            'title' => 'required|string|max:255|unique:media,title',
            'type' => 'required|in:series,movie',
            'genre' => 'required|string|max:100',
            'release_year' => 'required|integer|min:1900|max:2100',
            'total_episodes' => 'required_if:type,series|nullable|integer|min:1',
            'duration_minutes' => 'required_if:type,movie|nullable|integer|min:1',
            'thumbnail_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah ada',
            'type.required' => 'Tipe media wajib diisi',
            'type.in' => 'Tipe media harus series atau movie',
            'genre.required' => 'Genre wajib diisi',
            'release_year.required' => 'Tahun rilis wajib diisi',
            'release_year.integer' => 'Tahun rilis harus berupa angka',
            'total_episodes.required_if' => 'Jumlah episode wajib diisi untuk series',
            'duration_minutes.required_if' => 'Durasi wajib diisi untuk movie',
            'thumbnail_path.image' => 'File thumbnail harus berupa gambar',
            'thumbnail_path.mimes' => 'Format thumbnail harus jpg, jpeg, png, atau webp',
            'thumbnail_path.max' => 'Ukuran thumbnail maksimal 10 MB',
        ];
    }
}