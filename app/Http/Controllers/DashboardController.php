<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard with totals and recently added records.
     */
    public function index(): View
    {
        return view('dashboard', [
            'totalStudents' => Student::count(),
            'totalCourses' => Course::count(),
            'recentStudents' => Student::latest()->limit(5)->get(),
            'recentCourses' => Course::latest()->limit(5)->get(),
        ]);
    }
}
