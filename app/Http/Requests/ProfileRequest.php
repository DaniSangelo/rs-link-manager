<?php

namespace App\Http\Requests;

use App\Rules\CheckHandler;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * @property-read UploadedFile $photo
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
            'name' => ['required', 'string', 'max:30', 'min:3'],
            'description' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:1024'],
            'handler' => [
                'required',
                'string',
                'max:20',
                'min:3',
                Rule::unique('users')->ignore(auth()->user()),
                new CheckHandler(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'handler.unique' => 'Este handler já está em uso.',
            'handler.required' => 'O handler é obrigatório.',
            'handler.string' => 'O handler deve ser uma string.',
            'handler.max' => 'O handler deve ter no máximo 20 caracteres.',
            'handler.min' => 'O handler deve ter pelo menos 3 caracteres.',
            // 'handler.regex' => 'O handler deve iniciar com @ e conter apenas letras, números, _ e -',
        ];
    }
}
