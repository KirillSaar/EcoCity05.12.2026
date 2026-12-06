<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class EventStatusRequest extends FormRequest { public function authorize(): bool { return $this->user()?->can('changeStatus',$this->route('event'))===true; } public function rules(): array { return ['status'=>'required|in:draft,open,closed,completed,cancelled','comment'=>'nullable|string|max:2000']; } }
