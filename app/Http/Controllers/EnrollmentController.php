<?php
namespace App\Http\Controllers;

use App\Services\EnrollmentService;
use App\Http\Requests\EnrollmentStoreRequest;
use App\Http\Requests\EnrollmentUpdateRequest;
use App\Traits\ApiResponseTrait;
use OpenApi\Attributes as OA;

class EnrollmentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private EnrollmentService $enrollmentService) {}

    #[OA\Get(path: "/api/enrollments", summary: "Get list of enrollments", tags: ["Enrollments"])]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Enrollment")))]
    public function index()
    {
        return $this->successResponse($this->enrollmentService->getAll());
    }

    #[OA\Post(path: "/api/enrollments", summary: "Create a new enrollment", tags: ["Enrollments"])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/Enrollment"))]
    #[OA\Response(response: 201, description: "Created")]
    public function store(EnrollmentStoreRequest $request)
    {
        $enrollment = $this->enrollmentService->create($request->validated());
        return $this->successResponse($enrollment, "Created successfully", 201);
    }

    #[OA\Get(path: "/api/enrollments/{id}", summary: "Get an enrollment by ID", tags: ["Enrollments"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(ref: "#/components/schemas/Enrollment"))]
    public function show($id)
    {
        return $this->successResponse($this->enrollmentService->find($id));
    }

    #[OA\Put(path: "/api/enrollments/{id}", summary: "Update an enrollment", tags: ["Enrollments"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(content: new OA\JsonContent(ref: "#/components/schemas/Enrollment"))]
    #[OA\Response(response: 200, description: "Updated")]
    public function update(EnrollmentUpdateRequest $request, $id)
    {
        $enrollment = $this->enrollmentService->update($id, $request->validated());
        return $this->successResponse($enrollment, "Updated successfully");
    }

    #[OA\Delete(path: "/api/enrollments/{id}", summary: "Delete an enrollment", tags: ["Enrollments"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 204, description: "Deleted")]
    public function destroy($id)
    {
        $this->enrollmentService->delete($id);
        return $this->successResponse(null, "Deleted successfully", 204);
    }
}
