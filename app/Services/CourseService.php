<?php
namespace App\Services;

use App\Models\Course;
use App\Exceptions\ApiException;

class CourseService
{
    public function getAll() { return Course::all(); }
    
    public function create(array $data) { return Course::create($data); }
    
    public function find($id) {
        $course = Course::with('enrollments.student')->find($id);
        if (!$course) throw new ApiException("Course not found", 404);
        return $course;
    }
    
    public function update($id, array $data) {
        $course = $this->find($id);
        $course->update($data);
        return $course;
    }
    
    public function delete($id) {
        $course = $this->find($id);
        $course->delete();
        return true;
    }
}
