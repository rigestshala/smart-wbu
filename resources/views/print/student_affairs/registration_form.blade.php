<!DOCTYPE html>
<html>
<head>
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            padding-top: 0px;
            line-height: 25px;
        }

        p {
            text-align: justify;
        }

        h1, h2 {
            /* font-size: 15px; */
            /* margin-bottom: 2pt; */
            /* padding-bottom: 10px; */
            text-align: center;
        }

        h2 {
            text-align: center;
            padding-bottom: 10px;
        }

        h3 {
           background-color: #dddddd;
           padding-left: 2px;
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px; 
        }

        table th, table td {
            border: none;
            padding-bottom: 5px;
            padding-top: 5px;
            text-align: left;
        }

        table th {
            width: 40%;
        }

        .sign {
            font-size: 12px;
            margin-top: 60px;
        }

        .sign strong {
            font-size: 13px;
            margin-bottom: 20px;
        }

        div.sign .left {
            width:50%;
            float:left;
        }
        
        div.sign .right {
            width:48%;
            float:right;
            text-align:right;
        }
        @page {
            margin-top: 5rem;
            margin-bottom: 8rem;
            footer: footer;
        }
        @page :first {
            margin-top: 2rem;
            margin-bottom: 8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <table style="border: none">
            <tr>
                <td style="border: none;"><img src="logo-beder.png" style="height:auto; width:280px;"></td>
                <td style="text-align: right; border: none;"><img src="foto.png" style="height:auto; width:100px;"></td>
            </tr>
         </table>
        <h1 style="text-align: center; padding-top: 10px;">{{ trans('registration_form.form_registration') }}</h1>
        <h2 style="text-align: center;">{{ trans('registration_form.academic_year') }} 2024-2025</h2>

        {!! trans('registration_form.text')!!}

        <h3>{{ trans('registration_form.program_details') }}</h3>
        <table>
            <tr>
                <th>{{ trans('registration_form.faculty') }}</th>
                <td>: {{ $student->studyProgram->department->faculty->name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.department') }}</th>
                <td>: {{ $student->studyProgram->department->translated_name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.study_program') }}</th>
                <td>: {{ $student->studyProgram->name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.study_level') }}</th>
                <td>: {{ ucFirst($student->studyProgram->type) }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.study_form') }}</th>
                <td>: {{ app()->getLocale() === 'sq' ? 'Kohë e Plotë' : 'Full Time'}}</td>
            </tr>
        </table>

        <h3>{{ trans('registration_form.personal_details') }}</h3>
        <table>
            <tr>
                <th>{{ trans('registration_form.first_name') }} / {{ trans('registration_form.last_name') }}</th>
                <td>: {{ $student->first_name }} {{ $student->last_name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.gender') }}</th>
                <td>: {{ ucFirst($student->translated_gender) }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.father_name') }}</th>
                <td>: {{ $student->father_name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.date_of_birth') }}</th>
                <td>: {{ $student->birthdate->format('d.m.Y') }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.place_of_birth') }}</th>
                <td>: {{ $student->birthplace_city }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.municipality') }}</th>
                <td>: {{ $student->birthplace_municipality }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.village_city') }}</th>
                <td>: {{ $student->translated_birthplace_zone }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.id_number') }} / {{ trans('registration_form.document_type') }}</th>
                <td>: {{ $student->id_personal_number }} / {{ $student->translated_document_type }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.citizenship') }}</th>
                <td>: 
                    {{
                        app()->getLocale() === 'sq' && $student->nationality->nationality_female_sh 
                        ? $student->nationality->nationality_female_sh 
                        : ($student->nationality->nationality ?? $student->nationality->name)
                    }}
                </td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.marital_status') }}</th>
                <td>: {{ $student->translated_marital_status }}</td>
            </tr>
        </table>

        <pagebreak>
        <h3>{{ trans('registration_form.residence_contact_info') }}</h3>
        <table>
            <tr>
                <th>{{ trans('registration_form.municipality') }}</th>
                <td>: {{ $student->address_municipality }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.district') }}</th>
                <td>: {{ $student->address_district }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.village_city') }}</th>
                <td>: {{ $student->translated_address_zone }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.phone') }}</th>
                <td>: {{ $student->phone }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.email') }}</th>
                <td>: {{ $student->personal_email }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.father_phone') }}</th>
                <td>: {{ $student->father_phone }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.mother_phone') }}</th>
                <td>: {{ $student->mother_phone }}</td>
            </tr>
            @if ($student->legal_guardian_phone)
                <tr>
                    <th>{{ trans('registration_form.legal_guardian_phone') }}</th>
                    <td>: {{ $student->legal_guardian_phone }}</td>
                </tr>
            @endif
            <tr>
                <th>{{ trans('registration_form.address_during_study') }}</th>
                <td>: {{ $student->address }}</td>
            </tr>
        </table>

        <h3>{{ trans('registration_form.high_school_info') }}</h3>
        <table>
            <tr>
                <th>{{ trans('registration_form.high_school') }}</th>
                <td>: {{ $student->highSchool?->school_name }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.maturity_exam_id') }}</th>
                <td>: {{ $student->highSchool?->diploma_no }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.graduation_year') }}</th>
                <td>: {{ $student->highSchool?->graduation_date->year }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.average_grade') }}</th>
                <td>: {{ $student->highSchool?->average }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.vkm_average_grade') }}</th>
                <td>: {{ $student->highSchool?->average_vkm }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.school_type') }}</th>
                @if (app()->getLocale() == 'sq')
                    <td>: {{ ucfirst($student->highSchool?->school_type == 'public' ? "Publike" : "Private") }}</td>
                @else
                    <td>: {{ ucfirst($student->highSchool?->school_type == 'public' ? "Public" : "Private") }}</td>
                @endif
            </tr>
            <tr>
                <th>{{ trans('registration_form.city') }}</th>
                <td>: {{ $student->highSchool?->school_city }}</td>
            </tr>
            <tr>
                <th>{{ trans('registration_form.country') }}</th>
                <td>: {{ $student->highSchool?->country?->name }}</td>
            </tr>
        </table>

        @if ($student->studyProgram->type === 'master')
            <h3>{{ trans('registration_form.higher_education_details') }}</h3>
            <table>
                <tr>
                    <th>{{ trans('registration_form.university') }}</th>
                    <td>: {{ $student->previousUniversity?->school_name }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.faculty') }}</th>
                    <td>: {{ $student->previousUniversity?->faculty }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.program') }}</th>
                    <td>: {{ $student->previousUniversity?->program }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.average_grade') }}</th>
                    <td>: {{ $student->previousUniversity?->average }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.city') }}</th>
                    <td>: {{ $student->previousUniversity?->school_city }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.country') }}</th>
                    <td>: {{ $student->previousUniversity?->country?->name }}</td>
                </tr>
                <tr>
                    <th>{{ trans('registration_form.uni_graduation_year') }}</th>
                    <td>: {{ $student->previousUniversity?->graduation_date?->year }}</td>
                </tr>
            </table>
        @endif
        
        <h3>{{ trans('registration_form.foreign_languages') }}</h3>
        <table>
            <tr>
                <th>{{ trans('registration_form.language') }}</th>
                <td>{{ trans('registration_form.level') }}</td>
            </tr>
           
            @if ($student->languageInfo->isNotEmpty())
                @foreach ($student->languageInfo as $language)
                <tr>
                    <th>{{ $loop->iteration }}. {{ $language->language->name }}</th>
                    @if (app()->getLocale() == 'sq')
                        <td>: {{ $language->albanian_description }}</td>
                    @else
                        <td>: {{ $language->english_description }}</td>
                    @endif
                </tr>
                @endforeach
            @else
                <tr>
                    <th>1. ____________________</th>
                    <td>: _____________________</td>
                </tr>
            @endif
        </table>
    
        <pagebreak>
        <h3>{{ trans('registration_form.permission_for_data') }}</h3>
        {!! trans('registration_form.data_protection_law')!!}
    
        <h3>{{ trans('registration_form.student_declaration') }}</h3>
        <p>{{ trans('registration_form.declaration_content') }}</p>
        <p>{{ trans('registration_form.agree') }}</p>
        <div style="padding-left: 70px; padding-top: -40px;">
            <img src="checkbox.png" width="30" alt="">
        </div>
        
        <div class="sign">
            <div class="left">{{ trans('registration_form.signature') }}: _______________________________ </div>
            <div class="right">{{ trans('registration_form.date') }}: _____ /_____ / {{ $student->reg_date->year }}</div>
        </div>
    </div>

    {{-- <htmlpagefooter name="footer">
        <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-008-008-AL  Pub. Date: 01/10/2012 Upd: 02</div>
    </htmlpagefooter> --}}

    <htmlpagefooter name="footer">
        <div align="right" style="font-size: 10px; border-top: 2px solid gray;"><b><em>{PAGENO}</em></b></div>
    </htmlpagefooter>

    <setpagefooter name="footer"/>
</body>
</html>
