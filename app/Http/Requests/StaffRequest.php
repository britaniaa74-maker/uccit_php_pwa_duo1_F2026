
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffRequest extends FormRequest
{
    // Check that the user is logged in
    public function authorize(): bool
    {
        return auth()->check();
    }

    // Staff validation rules
    public function rules(): array
    {
        $staff = $this->route('staff');

        $emailRule = Rule::unique('staff', 'email');

        // Ignore the current staff member's email when editing
        if ($staff instanceof \App\Models\Staff) {
            $emailRule->ignore($staff);
        }

        return [
            'name' => 'required|string|max:150',

            'position' => 'required|string|max:100',

            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{6,14}$/'
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                $emailRule
            ],

            // Photo is required when adding but optional when editing
            'photo' => [
                $staff ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],
        ];
    }

    // Custom error messages
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the full name.',
            'name.max' => 'Name cannot exceed 150 characters.',

            'position.required' => 'Please enter a job position.',
            'position.max' => 'Position cannot exceed 100 characters.',

            'phone.required' => 'Please enter a telephone number.',
            'phone.regex' => 'Enter a valid international number, e.g. +18765550101.',

            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address already exists.',

            'photo.required' => 'Please upload a staff photo.',
            'photo.image' => 'The uploaded file must be an image.',
            'photo.mimes' => 'Only JPG, JPEG and PNG images are allowed.',
            'photo.max' => 'The photo must not exceed 2 MB.',
        ];
    }
}


