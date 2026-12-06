<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CaptainTransferRequest extends FormRequest { public function authorize(): bool{return $this->user()?->can('manage',$this->route('team'))===true;} public function rules(): array{return ['user_id'=>'required|integer|exists:users,id','password'=>'required|string'];} }
