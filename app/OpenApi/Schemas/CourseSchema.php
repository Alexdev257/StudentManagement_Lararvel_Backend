<?php
namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Course",
    title: "Course",
    description: "Course model",
    required: ["name", "code", "credits"],
    properties: [
        new OA\Property(property: "id", type: "integer", format: "int64"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "code", type: "string"),
        new OA\Property(property: "credits", type: "integer")
    ]
)]
class CourseSchema {}
