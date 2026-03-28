<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StudentService;

class StudentController extends Controller
{
    protected $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index(Request $request)
    {
        $students = $this->studentService->getAllStudents($request->all());
        return response()->json($students);
    }

    public function store(Request $request)
    {
          
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students,email',
            'phone_number' => 'required',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer',
            'address' => 'required'
        ]);

        $student = $this->studentService->createStudent($validated);

        return response()->json($student);
    }

    public function show($id)
    {
        return response()->json(
            $this->studentService->getStudent($id)
        );
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => "required|email|unique:students,email,$id",
            'phone_number' => 'required',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer',
            'address' => 'required'
        ]);

        $student = $this->studentService->updateStudent($id, $validated);

        return response()->json($student);
    }

    public function destroy($id)
    {
        $this->studentService->deleteStudent($id);

        return response()->json(['message' => 'Deleted successfully']);
    }
}
