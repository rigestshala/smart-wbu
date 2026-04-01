<x-layout>
    <div x-data="load()" x-cloak class="relative">
        <div class="mx-auto">
            <div class="mb-4">
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ trans('student_card/form.student_card') }}</h3>
                <!-- <p class="mb-1 max-w-2xl text-sm text-gray-500">{{ trans('student_card/form.fill_fields') }}</p> -->
            </div>

            @if( auth()->user()->person->currentClass != 1 || auth()->user()->person->status != 'ongoing')
                <div class="flex flex-col gap-3 bg-red-200 p-4 rounded-md text-red-800 mt-4">
                    <p>
                        <strong>ERROR!</strong> 
                        <br/>
                        Only first year students are eligible to apply for a student card.</p>
                </div>
            @elseif ($hasApplied)

                @php
                    $order = $currentApplications->sortBy('created_at')->pluck('id')->search($studentCardApplication->id) + 1;
                    $limit = 110;
                @endphp
                <div class="flex flex-col gap-3 @if ($order > $limit) bg-amber-200 text-amber-800 @else bg-green-200 text-green-800 @endif p-4 rounded-md">
                    <p class="font-bold">You have already applied for a student card on {{ $studentCardApplication->created_at->format('Y-m-d H:i') }}.</p>
                    <p>Application order: {{ $order}} / 110 @if ($order > $limit) <span class="text-red-500">(You are in waiting list)</span> @endif</p>

                </div>

                @if($order <= $limit)
                    <div class="flex flex-col gap-3 bg-yellow-200 p-4 rounded-md text-yellow-800 mt-4">
                        <p><strong>Reminder!</strong> 
                            <br/> You need to complete the payment of €5 to the bank account of the University and then complete the form application at the Registrar's Office.</p>
                    </div>
                @else
                    <div class="flex flex-col gap-3 bg-red-200 p-4 rounded-md text-red-800 mt-4">
                        <p><strong>Warning!</strong> 
                            <br/> Do not pay the fee until the Registrar's Office has confirmed you have left the waiting list.</p>
                    </div>
                @endif
            @else

                <div class="bg-green-200 text-green-800 border border-green-400 p-4 rounded-md shadow mb-4">
                    Current Applications: {{ $currentApplications->count() }} / 110
                </div>

                <form action="{{ route('card.store', $student->number) }}" method="POST" class="shadow">
                    @csrf
                    <div class="bg-white _text-blue-800 p-4 rounded-md">
                        <div style="padding: 20px;  font-family: Arial, sans-serif;">
                            <h2 class="font-bold" style="color: #2c3e50;">Apply for the Student Card!</h2>
                            <br>
                            <h3 style="color: #2c3e50;">🗓 Application Timeline:</h3> <br>
                            <ul class="list-disc list-inside ml-6">
                                <li><strong>Online Application (Smart WBU):</strong> October 22–26, 2025</li>
                                <li><strong>Bank Payment (€5):</strong> October 22–27, 2025</li>
                                <li><strong>Form Application at the Registrar's Office:</strong> October 28 – November 3, 2025</li>
                            </ul>

                            <br>

                            <div class="flex flex-col gap-3 bg-amber-200 p-4 rounded-md text-amber-800">
                                <p class="font-bold">⚠️ Important</p>
                                <ul class="list-disc list-inside ml-6" >
                                    <li>The number of available cards is limited (110). Applications will be processed on a first-come, first-served basis.</li>
                                    <li>Applications missing any of the required steps or submitted after the deadlines will not be considered.</li>
                                </ul>
                            </div>

                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mt-4" style="min-width: 120px;">Apply</button>

                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-layout>