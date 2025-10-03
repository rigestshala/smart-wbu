<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\StudentLanguage;

class ModifyAdmissionRequestData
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

        $data = $this->processRequestData($request->all());

        $request->merge($data, true);

        // dd($request->input());
        return $next($request);
    }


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
        
        if(isset($data['marital_status']) && $data['marital_status'] == 'single') {
            $data['marital_status'] = 0;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'married') {
            $data['marital_status'] = 1;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'divorced') {
            $data['marital_status'] = 2;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'widowed') {
            $data['marital_status'] = 3;
        } else if(isset($data['marital_status']) && $data['marital_status'] == 'other') {
            $data['marital_status'] = 4;
        }
 
        
        // Process language data to match the expected format
        if (isset($data['language']) && is_array($data['language'])) {
            $languageData = [];
            foreach ($data['language'] as $index => $language) {
                $languageData[$index] = [
                    'language_id' => $this->getLanguageId($language['language_id'] ?? null),
                    'is_native' => $language['is_native'] ?? false,
                    'level' => $language['level'] ?? null,
                    'exam_type' => $language['exam_type'] ?? null,
                    'exam_date' => $language['exam_date'] ?? null,
                    'score' => $language['score'] ?? null,
                ];
            }
            unset($data['language']);
            $data['language'] = $languageData;
            // dd($data['language']);
        }

        // Process high school data if present
        if (isset($data['high_school'])) {
            $data['high_school']['education_type'] = 'high school';

            $data['high_school']['study_language_id'] = $this->getLanguageId($data['high_school']['study_language_id'] ?? null);
        }

        // Process university data if present
        if (isset($data['university'])) {
            $data['university']['education_type'] = 'university';

            $data['university']['study_language_id'] = $this->getLanguageId($data['university']['study_language_id'] ?? null);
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
                    else {
                        $data[$parent][$child] = -1;
                    }
                }
            } elseif (isset($data[$field]) && $data[$field]) {
                $country = Country::where('iso_code', $data[$field])->first();
                if ($country) {
                    $data[$field] = $country->id;
                }
                else {
                    $data[$field] = -1;
                }
            }
        }

        // dd($data);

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

        $language = StudentLanguage::where('iso_code', $code)->first();
        return $language ? $language->id : null;
    }
}
