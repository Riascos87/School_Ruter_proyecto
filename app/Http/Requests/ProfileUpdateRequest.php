<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'address' => [
                Rule::requiredIf(fn () => $this->user()->role === 'guardian'),
                'nullable',
                'string',
                'max:250',
            ],
            'phone' => ['required', 'digits:10'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'driver_license_document' => [
                Rule::prohibitedIf(fn () => $this->user()->role !== 'driver'),
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'school_transport_permit_document' => [
                Rule::prohibitedIf(fn () => $this->user()->role !== 'driver'),
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'vehicle_capacity' => [
                Rule::requiredIf(fn () => $this->user()->role === 'driver'),
                'nullable',
                'integer',
                'between:2,80',
            ],
        ];
    }
}
