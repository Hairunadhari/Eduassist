<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'assessor';
    }

    public function rules(): array
    {
        return [
            'survey_date' => 'required|date|before_or_equal:today',
            'notes' => 'required|string|max:5000',
            'decision' => 'required|in:approved,rejected',
        ];
    }
}