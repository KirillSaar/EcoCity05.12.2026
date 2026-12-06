<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class VolunteerApplicationRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['full_name'=>['required','string','min:2','max:100','regex:/^(?=.*\s)[\pL\s-]+$/u'],'email'=>'required|email|max:255','phone'=>'required|string|max:30','participation_format'=>'required|in:individual,team','team_name'=>'nullable|required_if:participation_format,team|string|max:100','direction_id'=>'required|exists:directions,id','preferred_times'=>'required|array|min:1','preferred_times.*'=>'in:weekday_morning,weekday_evening,weekend','comment'=>'nullable|string|max:1000','consent'=>'accepted','website'=>'nullable']; } }
