<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class UserFilterRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['q'=>'nullable|string|max:150','status'=>'nullable|in:active,blocked','team_status'=>'nullable|in:with_team,without_team','sort'=>'nullable|in:name,created_at','direction'=>'nullable|in:asc,desc'];} }
