<?php
namespace App\Services;

use App\Models\Student;
use App\Exceptions\ApiException;

class StudentService
{
    public function getAll() { return Student::all(); }
    
    public function create(array $data) { return Student::create($data); }
    
    public function find($id) {
        $student = Student::with('enrollments.course')->find($id);
        if (!$student) throw new ApiException("Student not found", 404);
        return $student;
    }
    
    public function update($id, array $data) {
        $student = $this->find($id);
        $student->update($data);
        return $student;
    }
    
    public function delete($id) {
        $student = $this->find($id);
        $student->delete();
        return true;
    }
}
