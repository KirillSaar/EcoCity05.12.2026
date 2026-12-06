<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ReportFilterRequest extends FormRequest { public function authorize(): bool{return $this->user()?->isAdmin()===true;} public function rules(): array{return ['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from'];} }
