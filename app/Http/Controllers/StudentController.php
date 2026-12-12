<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        // Workshop 5: only return the page, students are loaded using Fetch
        return view('student.list');
    }

    public function data(Request $request)
    {
        // Get the search term from the request
        $search = $request->query('search', '');

        // Get the requested page
        $page = max((int) $request->query('page', 1), 1);
        $perPage = 10;

        // Create a Student query
        $query = Student::query();

        // Apply the search condition if a search term exists
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Total records, used to calculate the last page
        $total = $query->count();

        // Apply pagination using take() and skip()
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return the students and pagination information as JSON
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => max((int) ceil($total / $perPage), 1),
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}