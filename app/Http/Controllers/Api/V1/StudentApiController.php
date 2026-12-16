<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudentApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return StudentResource::collection(
            Student::query()
                ->with('schoolClass:id,class_code,class_name')
                ->orderBy('student_code')
                ->get(['id', 'class_id', 'student_code', 'full_name', 'status']),
        );
    }
}
