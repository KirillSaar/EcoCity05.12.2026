<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class DecideTeamApplicationRequest extends FormRequest { public function authorize(): bool { return $this->user()?->can('manage',$this->route('team'))===true; } public function rules(): array { return ['decision'=>'required|in:approve,reject','comment'=>'nullable|string|max:1000']; } }
