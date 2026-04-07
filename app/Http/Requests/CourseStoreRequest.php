<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidCourseCreditsRule;

class CourseStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'code' => 'required|string|unique:courses',
            'credits' => ['required', 'integer', new ValidCourseCreditsRule()],
        ];
    }
}
