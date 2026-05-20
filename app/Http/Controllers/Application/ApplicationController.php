<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Application\StoreUserApplicationRequest;
use App\Models\Application;
use App\Models\Course;
use Exception;
use Illuminate\Database\Eloquent\Builder;

class ApplicationController extends Controller
{
    public function store(StoreUserApplicationRequest $request, string $course)
    {
        try {
            $current_course = Course::where('slug', $course)->first();
            $application = Application::create([
                'date' => $request->date,
                'status' => 'pending',
                'user_id' => auth()->id(),
                'course_id' => $current_course->id,
                'payment_method_id' => $request->payment_method_id,
            ])->load(['course']);

            return redirect()->route('index')->with('success', "Вы записались на курс - {$application->course->name}");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(string $course)
    {
        $application = Application::whereHas('course', function (Builder $q) use ($course) {
            $q->where('slug', $course);
        })->where('user_id', auth()->id())->first();
        try {
            if ($application->status !== 'pending') {
                throw new Exception('Отмена заявки невозможна');
            }

            $application->update([
                'status' => 'rejected'
            ]);

            return redirect()->route('index')->with('success', 'Заявка отмена');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
