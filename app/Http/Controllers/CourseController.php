<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        return view('course.list', [
            'courses' => Course::visibleTo($request->user())->orderBy('name')->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate(['search' => ['nullable', 'string']]);
        $search = $validated['search'] ?? '';

        $courses = Course::visibleTo($request->user())->orderBy('name');

        if ($search !== '') {
            $term = strtr(Str::lower($search), ['!' => '!!', '%' => '!%', '_' => '!_']);
            $courses->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", ["%{$term}%"]);
        }

        return response()->json($courses->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']));
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully.");
    }

    public function show(Course $course): View
    {
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View
    {
        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
