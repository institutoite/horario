<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $this->ensureTeacher();

        $courses = Course::where('user_id', auth()->id())->latest()->get();

        return view('ite.courses.index', compact('courses'));
    }

    public function create()
    {
        $this->ensureTeacher();

        return view('ite.courses.create');
    }

    public function store(Request $request)
    {
        $this->ensureTeacher();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'academic_year' => ['required', 'string', 'max:40'],
        ]);

        $data['user_id'] = auth()->id();

        Course::create($data);

        return redirect()->route('courses.index')->with('status', 'Curso registrado.');
    }

    public function edit(Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        return view('ite.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'academic_year' => ['required', 'string', 'max:40'],
        ]);

        $course->update($data);

        return redirect()->route('courses.index')->with('status', 'Curso actualizado.');
    }

    public function destroy(Course $course)
    {
        $this->ensureTeacher();
        $this->authorizeCourse($course);

        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Curso eliminado.');
    }

    private function authorizeCourse(Course $course): void
    {
        abort_unless($course->user_id === auth()->id(), 403);
    }

    private function ensureTeacher(): void
    {
        abort_unless(auth()->user()?->role === 'teacher', 403);
    }
}
