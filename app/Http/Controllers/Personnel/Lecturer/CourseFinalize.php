<?php

namespace App\Http\Controllers\Personnel\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CourseFinalize extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Course $course)
    {
        $course->update(['grades_finalized' => true]);
        
        return response()->json(['success' => true, 'message' => 'Finalized successfully!']);
    }
}