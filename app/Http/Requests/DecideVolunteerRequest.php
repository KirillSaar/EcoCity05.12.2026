<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class DecideVolunteerRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['decision'=>'required|in:approve,reject','reason'=>'required_if:decision,reject|nullable|string|min:10|max:1000'];} }
