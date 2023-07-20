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
        // DB::statement("SELECT setval('pdf_generation_id_seq', (SELECT MAX(id) FROM pdf_generation))"); //TODO:fix this
     
        // DB::table('pdf_generation')->insert([
        //             'course_id' => $course->id,
        //             'finished' => true,
        //             'created_at' => Carbon::now()
        //         ]);
        $course->update(['grades_finalized' => true]);

        // return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Finalized successfully!']);
        return response()->json(['success' => true, 'message' => 'Finalized successfully!']);
    }
}