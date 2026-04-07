<?php
namespace App\Http\Controllers;

use App\Services\StudentService;
use App\Http\Requests\StudentStoreRequest;
use App\Http\Requests\StudentUpdateRequest;
use App\Traits\ApiResponseTrait;
use OpenApi\Attributes as OA;

class StudentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private StudentService $studentService) {}

    #[OA\Get(path: "/api/students", summary: "Get list of students", tags: ["Students"])]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Student")))]
    public function index()
    {
        return $this->successResponse($this->studentService->getAll());
    }

    #[OA\Post(path: "/api/students", summary: "Create a new student", tags: ["Students"])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/Student"))]
    #[OA\Response(response: 201, description: "Created")]
    public function store(StudentStoreRequest $request)
    {
        $student = $this->studentService->create($request->validated());
        return $this->successResponse($student, "Created successfully", 201);
    }

    #[OA\Get(path: "/api/students/{id}", summary: "Get a student by ID", tags: ["Students"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(ref: "#/components/schemas/Student"))]
    public function show($id)
    {
        return $this->successResponse($this->studentService->find($id));
    }

    #[OA\Put(path: "/api/students/{id}", summary: "Update a student", tags: ["Students"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(content: new OA\JsonContent(ref: "#/components/schemas/Student"))]
    #[OA\Response(response: 200, description: "Updated")]
    public function update(StudentUpdateRequest $request, $id)
    {
        $student = $this->studentService->update($id, $request->validated());
        return $this->successResponse($student, "Updated successfully");
    }

    #[OA\Delete(path: "/api/students/{id}", summary: "Delete a student", tags: ["Students"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 204, description: "Deleted")]
    public function destroy($id)
    {
        $this->studentService->delete($id);
        return $this->successResponse(null, "Deleted successfully", 204);
    }
}
