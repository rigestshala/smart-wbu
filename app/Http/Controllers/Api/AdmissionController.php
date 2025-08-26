<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AdmissionController as MainAdmissionController;
use App\Http\Requests\AdmissionPostRequest;
use App\Models\Admission;
use App\Models\AdmissionApplication;
use Illuminate\Http\JsonResponse;

class AdmissionController extends Controller
{
    /**
     * Store a newly created admission in storage.
     *
     * @param  \App\Http\Requests\AdmissionPostRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(AdmissionPostRequest $request): JsonResponse
    {
        $admission = app(MainAdmissionController::class)->store($request);

        if($admission instanceof Admission){
            return response()->json([
                'success' => true,
                'message' => 'Admission created successfully',
                'data' => [
                    'admission' => $admission
                ]
            ], 201);
        }

        return response()->json([
            'error' => true,
            'message' => 'Could not create admission',
        ], 500); 

    }
}
