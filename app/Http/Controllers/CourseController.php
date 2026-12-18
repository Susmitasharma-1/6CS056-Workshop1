<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     *
     * Normal users only see their own courses; admins see every course.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('difficulty', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search'));
    }

    /**
     * Search the courses the current user is allowed to see and return them as JSON.
     *
     * Normal users only search their own courses; admins search every course.
     */
    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return response()->json($courses);
    }

    /**
     * Show the form for creating a new course.
     */
    public function create(): View
    {
        return view('courses.create', [
            'difficultyLevels' => Course::DIFFICULTY_LEVELS,
        ]);
    }

    /**
     * Store a newly created course in storage.
     *
     * The course is created through the authenticated user's relationship,
     * so its owner is always the current user and any user_id submitted
     * by the browser is ignored.
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', [
            'course' => $course,
            'difficultyLevels' => Course::DIFFICULTY_LEVELS,
        ]);
    }

    /**
     * Update the specified course in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
