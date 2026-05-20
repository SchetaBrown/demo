<?php

namespace App\Http\Controllers\Review;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Review\StoreReviewRequest;
use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use Exception;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, string $course)
    {
        try {
            $current_course = Course::where('slug', $course)->first();

            $applications = Application::where('user_id', auth()->id())->where('course_id', $current_course->id)->exists();

            if (!$applications) {
                throw new Exception("Для начала оформите курс");
            }

            Review::create([
                'text' => $request->text,
                'course_id' => $current_course->id,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'Отзыв добавлен');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(string $course, Review $review)
    {
        try {
            $review->delete();

            return back()->with('success', 'Отзыв удален');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
