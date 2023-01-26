<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

</head>
<body>
    <section class="container mt-8 mx-auto">
        <div class="flex justify-center">
            <div class="w-full max-w-md">
                <form action="{{ route('impersonate') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                            User email
                        </label>
                        <input id="email" name="email" type="email" placeholder="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <button  type="submit" class="bg-blue-500 hover:bg-blue-700 w-full text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Impersonate
                    </button>
                </form>
            </div>
            <hr>
            </div class="flex gap-5">
               
            </div>

        
            
        <div class="grid grid-cols-4 gap-4">
            @foreach([
                'bis_admission' => 'Admission',
                'bis_student_affairs' => 'Student Affairs', 
                'bis_finance' => 'Finance',
                'bis_human_resources' => 'Human Resources',
                'bis_university_manager'=> 'University Menager',
                'bis_academic_lecturer'=> 'Academic Lecturer',
                'head_of_office'=> 'Head of Office',
                'bis_department_secretary'=> 'Department Secretary',
                'bis_department_head'=> 'Department Head'] as $role_key => $role)
                <div>
                    @php
                        $role_ids = \DB::table('personnel_roles')->where('bis_role_key', $role_key)->pluck('id');
                        foreach($role_ids as $rid){
                            $personnel_id = optional(\DB::table('personnel_appointments')
                                ->where('personnel_role_id', $rid)
                                ->where('start_date', '<', now())
                                ->where('end_date', '>',now())->first())
                                    ->personnel_id;
                            $personnel = \App\Models\Personnel::find($personnel_id);
                            if($personnel) break;
                        }
                    @endphp
                    @if($personnel)
                        <div>
                            <form action="{{ route('impersonate') }}" method="POST" class="bg-white shadow-md rounded px-8 py-5 mb-4">
                                @csrf
                                <input id="email" name="email" type="hidden" value="{{ $personnel->email }}">
                                <button  type="submit" class="bg-amber-500 hover:bg-amber-700 w-full text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    {{ $role }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
        @endforeach
        </div>    
    </section>
</body>
</html>