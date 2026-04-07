<?php
namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Enrollment",
    title: "Enrollment",
    description: "Enrollment model",
    required: ["student_id", "course_id"],
    properties: [
        new OA\Property(property: "id", type: "integer", format: "int64"),
        new OA\Property(property: "student_id", type: "integer", format: "int64"),
        new OA\Property(property: "course_id", type: "integer", format: "int64"),
        new OA\Property(property: "grade", type: "string")
    ]
)]
class EnrollmentSchema {}
