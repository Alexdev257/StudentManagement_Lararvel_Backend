<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidCourseCreditsRule;

class CourseUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string',
            'code' => 'sometimes|required|string|unique:courses,code,' . $this->route('course'),
            'credits' => ['sometimes', 'required', 'integer', new ValidCourseCreditsRule()],
        ];
    }
}
