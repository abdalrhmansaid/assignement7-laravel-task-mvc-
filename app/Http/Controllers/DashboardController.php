<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $latestCourses = Course::withCount('students')->latest()->take(5)->get();
        $latestStudents = Student::with('course')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCourses',
            'totalStudents',
            'latestCourses',
            'latestStudents'
        ));
    }
}
