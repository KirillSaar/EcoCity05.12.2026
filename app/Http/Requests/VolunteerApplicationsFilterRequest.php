<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class VolunteerApplicationsFilterRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['status'=>'nullable|in:all,pending,approved,rejected','q'=>'nullable|string|max:150'];} }
