<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class RemoveTeamFromEventRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['reason'=>'required|string|min:5|max:1000'];} }
