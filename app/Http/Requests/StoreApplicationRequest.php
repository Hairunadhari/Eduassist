<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'student';
    }

    public function rules(): array
    {
        return [
            'parent_income' => [
                'required', 'integer', 'min:0'
            ],
            'dependents' => [
                'required', 'integer', 'min:1'
            ],
            'parent_job' => [
                'required',
                'in:unemployed,irregular,self_employed,permanent'
            ],
            'house_status' => [
                'required',
                'in:shared,rented,owned'
            ],
            'sktm' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048'
            ],
        ];
    }
}
