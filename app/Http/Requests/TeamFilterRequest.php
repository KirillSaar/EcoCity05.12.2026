<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class TeamFilterRequest extends FormRequest { public function authorize(): bool{return $this->user()!==null;} public function rules(): array{return ['q'=>'nullable|string|max:100','available'=>'nullable|boolean','sort'=>'nullable|in:name,members','include_disbanded'=>'nullable|boolean'];} }
