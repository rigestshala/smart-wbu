<x-card title="Language Info">
    <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 text-gray-800">Is Main?</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white">
                    <input type="checkbox" id="is_main" name="is_main"
                       class="focus:ring-red-800 h-4 w-4 text-red-900 border-gray-300 rounded cursor-pointer">
                    <label for="is_main" class="ml-2 font-medium text-gray-600">This language is main</label>
                </div>
                <div>
                    @error('is_main')
                        <small class="font-bold text-red-500">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    @php $levelOptions = collect(\App\Models\StudentLanguageInfo::$level)
        ->map(fn($k , $t) => ['key' => $k, 'label' => $t])
    @endphp
    <x-students-inputs::select-input
        label="Level"
        key="label"
        placeholder="Select level"
        :options="$levelOptions">
    </x-studens-inputs::select-input>

    @php $trainingOptions = collect(\App\Models\StudentLanguageInfo::$training_type)
        ->map(fn( $t, $k ) => ['key' => $k, 'label' => $t])
    @endphp
    <x-students-inputs::select-input
        label="Training Type"
        key="training_type"
        placeholder="Select training type"
        :options="$trainingOptions">
    </x-studens-inputs::select-input>
    @php $examOptions = collect(\App\Models\StudentLanguageInfo::$exam_type)
        ->map(fn( $t, $k ) => ['key' => $k, 'label' => $t])
    @endphp
    <x-students-inputs::select-input
        label="Exam Type"
        key="exam_type"
        placeholder="Select exam type"
        :options="$examOptions">
    </x-studens-inputs::select-input>
    <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 text-gray-800">Score</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white">
                    <input type="number" id="score" name="score" placeholder="Type exam score"
                       class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300">
                </div>
                <div>
                    @error('score')
                        <small class="font-bold text-red-500">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</x-card>

