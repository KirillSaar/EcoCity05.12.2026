<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rules\Password;
class RegisterRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>'required|string|min:2|max:100','email'=>'required|email|max:255','phone'=>'required|string|max:30','password'=>['required','confirmed',Password::min(8)->letters()->numbers()]]; } }
