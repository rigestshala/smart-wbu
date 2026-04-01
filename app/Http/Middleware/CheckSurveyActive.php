<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Auth;

class CheckSurveyActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $student = Auth::user()->person;
        $programType = $student->studyProgram->type;

        // Get survey dates based on program type
        $startDate = Config::get("app.survey.{$programType}_start_date");
        $endDate = Config::get("app.survey.{$programType}_end_date");
        $currentDate = now();

        if ($student->nationality->name != 'Albania') {
            \App::setLocale('en');
        }

        $currentSemester = app('currentSemester');

        $studentSemesterCoursesCount = $student->courses()->where('courses.semester_id', $currentSemester->id)->pluck('code')->count();//->get()->map->surveyPersonnel->flatten()->count();
        $studentSurveyCount = $student->surveys()->where('semester_id', $currentSemester->id)->pluck('course_id')->unique()->count();

                // dd([
                //     $student->courses()->where('courses.semester_id', $currentSemester->id)->pluck('code'),
                //     $studentSemesterCoursesCount,
                //     $studentSurveyCount]);

        if ($currentDate >= $startDate && $currentDate <= $endDate) {
            // Survey is active, allow access to survey routes
            if ($request->routeIs('survey*')) {
                return $next($request);
            } elseif ($studentSemesterCoursesCount === $studentSurveyCount) {
                // Student has submitted all surveys, allow access to other actions
                return $next($request);
            } else {

                // Redirect to survey route or display a message
                return redirect()->route('survey.index');
            }
        } elseif (($currentDate < $startDate || $currentDate > $endDate) && $request->routeIs('survey*')) {
            return redirect()->route('home');
        }

        // Survey is not active, allow access to all routes
        return $next($request);
    }
}
