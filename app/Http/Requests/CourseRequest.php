<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CourseRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return ['code'=>['required','regex:/^[A-Z]{3}[0-9]{3}$/',\Illuminate\Validation\Rule::unique('courses','code')->ignore($this->route('course')?->id)],'name'=>'required|string|max:150','credits'=>'required|integer|between:1,4','prerequisites'=>'nullable|string|max:255','description'=>'required|string']; }
}
