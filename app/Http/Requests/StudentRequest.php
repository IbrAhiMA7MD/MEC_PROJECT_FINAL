<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'full_name'     => ['required'],
    'username'      => ['required','unique:users'],
    'email'         => ['required','email','unique:users'],
    'phone'         => ['nullable','regex:/^(010|011|012|015)[0-9]{8}$/'],
    'date_of_birth' => ['required', 'date', 'before:today'],
    'country'       => ['required', 'string', 'max:100'],
    'password'      => ['required', 'string', 'min:8'],
    'role'          => ['in:admin,user'],
        ];
    }
    public function messages()
    {
        return[
             'full_name.required'     => "Please enter a valid name",
    'email.required'         => "Please enter a valid email",
    'country.required'       => "Please enter a valid country",
    'date_of_birth.required' => "Please enter a valid date",
    'password.required'      => "Please enter a password",
    'email.email'            => "Please enter a valid email",
    'email.unique'           => "This email is already in use",
    'username.unique'        => "This username is already in use",

        ];
    }
}
