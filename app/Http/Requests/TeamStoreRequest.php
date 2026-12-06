<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class TeamStoreRequest extends FormRequest { public function authorize(): bool { return $this->user() !== null && ($this->route('team') ? $this->user()->can('update',$this->route('team')) : $this->user()->can('create',\App\Models\Team::class)); } public function rules(): array { return ['name'=>'required|string|min:3|max:50','description'=>'nullable|string|max:2000']; } }
