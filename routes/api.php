<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;

// Return all courses as JSON.
Route::get('/courses', function () {
    return response()->json(
        Course::all()
    );
});
