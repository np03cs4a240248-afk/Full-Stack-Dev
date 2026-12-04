<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id)
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }

    public function index()
    {
        return view('students.index');
    }

    // Workshop 5: Student Search and Pagination
    public function data(Request $request)
    {
        // Get the search term
        $search = $request->input('search', '');

        // Get the requested page
        $page = max(1, (int) $request->input('page', 1));

        // Number of students per page
        $pageSize = 10;

        // Create student query
        $query = Student::query();

        // Search students by name
        if ($search !== '') {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        // Count matching students
        $total = $query->count();

        // Calculate the last page
        $lastPage = max(1, (int) ceil($total / $pageSize));

        $page = min($page, $lastPage);

        // Retrieve students for the requested page
        $students = $query
            ->orderBy('id', 'desc')
            ->skip(($page - 1) * $pageSize)
            ->take($pageSize)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student));

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}