<?php
namespace App\Services;

use App\Models\Enrollment;
use App\Exceptions\ApiException;
use App\Events\StudentEnrolledEvent;

class EnrollmentService
{
    public function getAll() { return Enrollment::with(['student', 'course'])->get(); }
    
    public function create(array $data) {
        $enrollment = Enrollment::create($data);
        Event(new StudentEnrolledEvent($enrollment));
        return $enrollment;
    }
    
    public function find($id) {
        $enrollment = Enrollment::with(['student', 'course'])->find($id);
        if (!$enrollment) throw new ApiException("Enrollment not found", 404);
        return $enrollment;
    }
    
    public function update($id, array $data) {
        $enrollment = $this->find($id);
        $enrollment->update($data);
        return $enrollment;
    }
    
    public function delete($id) {
        $enrollment = $this->find($id);
        $enrollment->delete();
        return true;
    }
}
