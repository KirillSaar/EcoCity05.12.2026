<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class AttendanceRequest extends FormRequest { public function authorize(): bool{return $this->user()?->can('changeStatus',$this->route('event'))===true && $this->route('event')->status==='completed' && now()->lte($this->route('event')->ends_at->addDays(7));} public function rules(): array{return ['attended'=>'nullable|array','attended.*'=>'integer|exists:users,id'];} }
