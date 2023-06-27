<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CourseUnblock extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($courseId)
    {
        DB::table('pdf_generation')
            ->where('course_id', $courseId)
            ->whereNull('deleted_at')
            ->update(['deleted_at'=> Carbon::now()]);

        return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Successfully unblocked!']);
    }

}
