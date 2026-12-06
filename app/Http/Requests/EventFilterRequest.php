<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class EventFilterRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['q'=>'nullable|string|max:150','direction_id'=>'nullable|integer|exists:directions,id','status'=>'nullable|in:open,closed,completed,cancelled,draft','from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from','available'=>'nullable|boolean','sort'=>'nullable|in:date,places'];} }
