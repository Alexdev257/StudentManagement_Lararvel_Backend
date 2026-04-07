<?php
namespace App\Http\Controllers;

use App\Services\CourseService;
use App\Http\Requests\CourseStoreRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Traits\ApiResponseTrait;
use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private CourseService $courseService) {}

    #[OA\Get(path: "/api/courses", summary: "Get list of courses", tags: ["Courses"])]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Course")))]
    public function index()
    {
        return $this->successResponse($this->courseService->getAll());
    }

    #[OA\Post(path: "/api/courses", summary: "Create a new course", tags: ["Courses"])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/Course"))]
    #[OA\Response(response: 201, description: "Created")]
    public function store(CourseStoreRequest $request)
    {
        $course = $this->courseService->create($request->validated());
        return $this->successResponse($course, "Created successfully", 201);
    }

    #[OA\Get(path: "/api/courses/{id}", summary: "Get a course by ID", tags: ["Courses"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Successful operation", content: new OA\JsonContent(ref: "#/components/schemas/Course"))]
    public function show($id)
    {
        return $this->successResponse($this->courseService->find($id));
    }

    #[OA\Put(path: "/api/courses/{id}", summary: "Update a course", tags: ["Courses"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(content: new OA\JsonContent(ref: "#/components/schemas/Course"))]
    #[OA\Response(response: 200, description: "Updated")]
    public function update(CourseUpdateRequest $request, $id)
    {
        $course = $this->courseService->update($id, $request->validated());
        return $this->successResponse($course, "Updated successfully");
    }

    #[OA\Delete(path: "/api/courses/{id}", summary: "Delete a course", tags: ["Courses"])]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 204, description: "Deleted")]
    public function destroy($id)
    {
        $this->courseService->delete($id);
        return $this->successResponse(null, "Deleted successfully", 204);
    }
}
