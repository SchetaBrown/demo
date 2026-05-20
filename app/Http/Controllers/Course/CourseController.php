<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PaymentMethod;
use App\Models\Review;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::whereHas('applications', function ($q) {
            $q->where('user_id', '!=', auth()->id());
        })->get();

        return view('pages.course.index', compact(['courses']));
    }

    public function create(string $course)
    {
        $current_course = Course::where('slug', $course)->first();
        $methods = PaymentMethod::get();
        $reviews = Review::with(['user'])->whereHas('course', function ($q) use ($course) {
            $q->where('slug', $course);
        })->get();

        return view('pages.course.create', [
            'course' => $current_course,
            'methods' => $methods,
            'reviews' => $reviews,
        ]);
    }
}
