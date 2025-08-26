<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AdmissionController as MainAdmissionController;
use App\Http\Requests\AdmissionPostRequest;
use App\Models\Admission;
use App\Models\AdmissionApplication;
use App\Models\Country;
use App\Models\Language;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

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
        $data = $this->processRequestData($request->all());
        
        $request = app(AdmissionPostRequest::class, $data);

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

    /**
     * Process the request data before passing it to the main controller.
     *
     * @param  array  $data
     * @return array
     */
    protected function processRequestData(array $data): array
    {
        // Process country codes
        $data = $this->processCountryCodes($data);
        // $data = new AdmissionPostRequest($data);

        if(isset($data['gender']) && $data['gender'] == 'M') {
            $data['gender'] = 1;
        } else if(isset($data['gender']) && $data['gender'] == 'F') {
            $data['gender'] = 0;
        }
        
        if(isset($data['marital_status']) && $data['marital_status'] == 'Single') {
            $data['marital_status'] = 1;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'Married') {
            $data['marital_status'] = 2;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'Divorced') {
            $data['marital_status'] = 3;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'Widowed') {
            $data['marital_status'] = 4;
        }
        
        // Process language data to match the expected format
        if (isset($data['languages']) && is_array($data['languages'])) {
            $languageData = [];
            foreach ($data['languages'] as $index => $language) {
                $languageData[$index] = [
                    'language_id' => $this->getLanguageId($language['language_code'] ?? null),
                    'is_native' => $language['is_native'] ?? false,
                    'level' => $language['level'] ?? null,
                    'exam_type' => $language['exam_type'] ?? null,
                    'exam_date' => $language['exam_date'] ?? null,
                    'score' => $language['score'] ?? null,
                ];
            }
            $data['language'] = $languageData;
            unset($data['languages']);
        }

        // Process high school data if present
        if (isset($data['high_school'])) {
            $data['high_school']['education_type'] = 'high school';
        }

        // Process university data if present
        if (isset($data['university'])) {
            $data['university']['education_type'] = 'university';
        }

        return $data;
    }

    /**
     * Process country codes in the request data.
     *
     * @param  array  $data
     * @return array
     */
    protected function processCountryCodes(array $data): array
    {
        $countryFields = [
            'birthplace_country_id',
            'citizenship',
            'second_citizenship',
            'address_country_id',
            'family_address_country_id',
            'high_school.school_country_id',
            'university.school_country_id'
        ];

        foreach ($countryFields as $field) {
            if (str_contains($field, '.')) {
                // Handle nested fields (e.g., high_school.school_country_id)
                list($parent, $child) = explode('.', $field, 2);
                if (isset($data[$parent][$child]) && $data[$parent][$child]) {
                    $country = Country::where('iso_code', $data[$parent][$child])->first();
                    if ($country) {
                        $data[$parent][$child] = $country->id;
                    }
                }
            } elseif (isset($data[$field]) && $data[$field]) {
                $country = Country::where('iso_code', $data[$field])->first();
                if ($country) {
                    $data[$field] = $country->id;
                }
            }
        }

        return $data;
    }

    /**
     * Get language ID from language code.
     *
     * @param  string|null  $code
     * @return int|null
     */
    protected function getLanguageId(?string $code): ?int
    {
        if (!$code) {
            return null;
        }

        $language = Language::where('code', $code)->first();
        return $language ? $language->id : null;
    }
}
