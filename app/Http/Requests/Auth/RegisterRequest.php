<?php

namespace App\Http\Requests\Auth;

use App\DataTransferObjects\Auth\RegisterData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string','min:3', 'max:30', 'alpha_dash', 'unique:users,name'],
            'email' => ['required', 'string', 'lower_case', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:5', 'max:255', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Choisis un pseudo',
            'name.min' => 'Le pseudo doit faire au moins 3 caracteres',
            'name.max' => 'Le pseudo doit au maximum faire 30 caracteres',
            'name.alpha_dash' => 'Le pseudo accepte lettres, chiffres, tirets et underscores.',
            'name.unique' => 'Ce pseudo est déjà pris.',
            'email.required' => 'Indique ton email.',
            'email.email' => "Cet email n'est pas valide.",
            'email.lowercase' => 'Écris ton email en minuscules.',
            'email.unique' => 'Un compte existe déjà avec cet email.',
            'password.required' => 'Choisis un mot de passe.',
            'password.min' => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe sont différents.',
        ];
    }
    public function toDto():RegisterData
    {
        $data = $this->validated();

        return new RegisterData(
            name : $data['name'],
            email : $data['email'],
            password : $data['password'],
        );
    }
}
