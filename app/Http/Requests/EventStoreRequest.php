<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Validator; use Carbon\Carbon;
class EventStoreRequest extends FormRequest {
 public function authorize(): bool{return $this->route('event') ? ($this->user()?->can('update',$this->route('event'))===true) : ($this->user()?->can('create',\App\Models\Event::class)===true);}
 public function rules(): array{return ['direction_id'=>'required|exists:directions,id','title'=>'required|string|min:5|max:150','description'=>'required|string|min:50|max:10000','starts_at'=>'required|date','ends_at'=>'required|date|after:starts_at','address'=>'required|string|max:255','capacity'=>['required','integer','min:'.config('ecocity.min_team_size'),'max:1000'],'registration_starts_at'=>'required|date','registration_ends_at'=>'required|date|after_or_equal:registration_starts_at|before_or_equal:starts_at','version'=>$this->isMethod('PUT')?'required|integer|min:1':'nullable|integer|min:1','image'=>'nullable|file|mimes:jpg,jpeg,png,webp|dimensions:min_width=800,min_height=450|max:2048','remove_image'=>'nullable|boolean'];}
 public function withValidator(Validator $validator): void{$validator->after(function(Validator $v){$a=$this->input('starts_at');$b=$this->input('ends_at');if($a&&$b){try{if(Carbon::parse($a)->diffInMinutes(Carbon::parse($b))>720)$v->errors()->add('ends_at','Длительность мероприятия не может превышать 12 часов.');}catch(\Throwable){}}});}
}
