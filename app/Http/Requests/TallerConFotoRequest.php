<?php

namespace App\Http\Requests;

class TallerConFotoRequest extends TallerRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.image' => 'Elegí una imagen válida.',
            'foto.mimes' => 'La foto tiene que ser JPG, PNG o WebP.',
            'foto.max' => 'La foto puede pesar hasta 2 MB.',
            'foto.dimensions' => 'La foto puede medir hasta 5000 píxeles de ancho y de alto.',
            'foto.uploaded' => 'No se pudo subir la foto. Revisá que pese hasta 2 MB.',
        ];
    }
}
