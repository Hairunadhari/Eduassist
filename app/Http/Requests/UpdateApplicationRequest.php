<?php

namespace App\Http\Requests;

class UpdateApplicationRequest extends StoreApplicationRequest
{
    public function rules(): array
    {
        return array_replace(parent::rules(), [
            'sktm' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    }
}