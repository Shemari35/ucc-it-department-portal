<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Staff;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function courses()
    {
        $courses = Course::all();

        return view('courses.index', compact('courses'));
    }

    public function courseDetails(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function staff()
    {
        $staff = Staff::all();

        return view('staff.index', compact('staff'));
    }

    public function admissions()
    {
        return view('admissions');
    }

    public function social()
    {
        return view('social');
    }

    public function contact()
    {
        return view('contact');
    }
}
