<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class AuditFilterRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['user_id'=>'nullable|integer|exists:users,id','subject_type'=>'nullable|string|max:255','action'=>'nullable|string|max:255','from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from'];} }
