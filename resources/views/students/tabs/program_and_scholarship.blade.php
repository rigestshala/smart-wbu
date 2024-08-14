{{-- <x-card title="Program & Scholarship">
    @php
        $scholarships = App\Models\Scholarship::active()->orderByDesc('percentage')->get();
    @endphp
    <div x-data="{
                scholarships: {{  Js::from($scholarships) }},
                selectedScholarship: {{ old('scholarship_id') ?? ($admission->scholarship_id ?? 'null') }},
                scholarshipPercentage: {{ old('scholarship_percent') ?? $admission->scholarship_percent }}
             }" 
             x-init="$watch('selectedScholarship', (scholarshipId) => {
                scholarshipPercentage = scholarships.filter( s => s.id == scholarshipId )[0].percentage
             })">
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Scholarship Type</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white flex flex-col">
                        <select x-model="selectedScholarship" id="scholarship_id" name="scholarship_id" class="bg-cyan-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 rounded-md text-sm border-gray-300">
                            <option value="">Select scholarship type</option>
                            <template x-for="scholarship in scholarships">
                                <option :value="scholarship.id" x-bind:selected="selectedScholarship === scholarship.id" x-text="scholarship.name" ></option>
                            </template>
                        </select>
                    </div>
                    @error('scholarship_id')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Scholarship Percent</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white">
                        <div class="flex flex-col flex-grow">
                            <input type="number" name="scholarship_percent" id="scholarship_percent" 
                                class ="bg-cyan-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 w-full rounded-md text-sm border-gray-300" 
                                placeholder="0.00"
                                x-model = "scholarshipPercentage">
                                @if($errors->has( 'scholarship_percent' ))
                                    <small class="font-bold text-xs text-red-500">
                                        {{$errors->first( 'scholarship_percent'  )}}
                                    </small>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-card> --}}

<x-card title="Program & Scholarship">
    <div x-data="{
                scholarships: {{ Js::from($scholarships) }},
                studyPrograms: {{ Js::from($studyPrograms) }},
                selectedProgramId: {{ old('study_program_id') ?? $student->study_program_id ?? 'null' }},
                selectedScholarshipId: {{ old('scholarship_id') ?? $student->scholarship_id ?? 'null' }},
                scholarshipPercent: {{ old('scholarship_percent') ?? $student->scholarship_percent ?? 0 }},
                scholarshipAmount: {{ old('scholarship_amount') ?? $student->scholarship_amount ?? 0 }},
                scholarshipPercentError: '',
                nationality: '{{ old('is_albanian') ?? ($student->is_albanian ? 'true' : 'false') }}',
                get selectedProgram() {
                    return Object.values(this.studyPrograms).find(program => program.id == this.selectedProgramId) || {};
                },
                get programFee(){
                    if (this.nationality === 'false' && this.selectedProgram.fee) {
                        return 374000;
                    }
                    return this.selectedProgram.fee.fee;
                },
                updateScholarshipAmount() {
                    if (this.selectedProgram.fee && this.selectedProgram.fee.fee) {
                        this.scholarshipAmount = (this.scholarshipPercent / 100) * this.programFee;
                    }
                },
                updateScholarshipPercent() {
                    if (this.selectedProgram.fee && this.selectedProgram.fee.fee) {
                        this.scholarshipPercent = (this.scholarshipAmount / this.programFee) * 100;
                    }
                },
                validateScholarshipPercent() {
                    if (this.scholarshipPercent < 0 || this.scholarshipPercent > 100) {
                        this.scholarshipPercentError = 'Scholarship percent must be between 0 and 100.';
                    } else {
                        this.scholarshipPercentError = '';
                    }
                },
                resetScholarship(fullReset = false) {
                    if (fullReset) {
                        this.selectedScholarshipId = null;
                    }
                    this.scholarshipPercent = 0;
                    this.scholarshipAmount = 0;
                }
            }" 
            x-init="
                $watch('scholarshipPercent', () => { 
                    validateScholarshipPercent();
                    if (!scholarshipPercentError) updateScholarshipAmount();
                });
                $watch('scholarshipAmount', () => updateScholarshipPercent());
                $watch('selectedProgramId', () => resetScholarship(true));
                $watch('selectedScholarshipId', (newVal) => {
                    if (!newVal) {
                        resetScholarship();
                    }
                });
                $watch('nationality', () => {
                    updateScholarshipPercent();
                });
            ">
        <div class="space-y-6 sm:space-y-5">

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:pt-5">
                <label for="nationality" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">Nationality</label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <div class="flex items-center gap-6 mt-2">
                        <div class="flex items-center">
                            <input x-model="nationality" type="radio" id="albanian" name="is_albanian" value="true" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                            <label for="albanian" class="hover:cursor-pointer ml-2 block text-sm font-medium text-gray-700">
                                Albanian
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input x-model="nationality" type="radio" id="international" name="is_albanian" value="false" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                            <label for="international" class="hover:cursor-pointer ml-2 block text-sm font-medium text-gray-700">
                                International
                            </label>
                        </div>
                        <div class="text-sm text-gray-700 ml-4"><i>(For program fee purposes)</i></div>
                    </div>
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="program" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Study Program </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <select x-model="selectedProgramId" id="program" name="study_program_id" autocomplete="off" class="block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        <option value="{{ null }}">Select program</option>
                        @foreach ($studyPrograms as $program)
                            <option value="{{ $program->id }}">{{ $program->name }}</option>
                        @endforeach
                    </select>
                    @error('study_program_id')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="program_fee" class="block text-sm font-medium text-gray-700 sm:mt-px sm:py-2"> Program Fee </label>
                <div class="sm:mt-2 sm:col-span-2">
                    <input type="number" name="program_fee" x-bind:value="selectedProgram.fee && selectedProgram.fee.fee ? parseFloat(programFee).toFixed(2).replace(/\.00$/, '') : null" hidden>
                    <template x-if="!selectedProgramId">
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-red-400">No program selected</span>
                    </template>
                    <template x-if="selectedProgramId">
                        <div>
                            <span x-text="selectedProgram.fee && selectedProgram.fee.fee ? parseFloat(programFee).toFixed(2).replace(/\.00$/, '') + ' ALL' : 'No fee information available'" class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-1 -mb-10 rounded border border-yellow-300"></span>                    
                            <span x-text="`~ ${Math.round((programFee/100), 2)} Euro`" class="text-sm font-medium text-gray-700"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="scholarship" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Scholarship Type </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <select x-model="selectedScholarshipId" id="scholarship" name="scholarship_id" autocomplete="off" class="block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:text-sm border-gray-300 rounded-md" :disabled="!selectedProgramId">
                        <option value="{{ null }}">Select scholarship</option>
                        @foreach ($scholarships as $scholarship)
                            <option value="{{ $scholarship->id }}">{{ $scholarship->name }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_id')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="scholarship_percent" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Scholarship Percent </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <input type="number" x-on:focus="(e) => {if(e.target.value == 0) e.target.value = ''}" @keyup.debounce.300ms="(e) => scholarshipPercent = e.target.value" x-bind:value="Math.round(scholarshipPercent, 2)" name="scholarship_percent" id="scholarship_percent" min="0" max="100" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md" :disabled="!selectedProgramId || !selectedScholarshipId">
                    <span x-show="scholarshipPercentError" x-text="scholarshipPercentError" class="text-red-500 text-sm"></span>
                    @error('scholarship_percent')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="scholarship_amount" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Scholarship Amount </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2 flex gap-4 items-center">
                    <input type="number" x-on:focus="(e) => {if(e.target.value == 0) e.target.value = ''}" @keyup.debounce.300ms="(e) => scholarshipAmount = e.target.value" x-bind:value="Math.round(scholarshipAmount, 2)" name="scholarship_amount" id="scholarship_amount" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md" :disabled="!selectedProgramId || !selectedScholarshipId">
                    <span x-text="`~ ${Math.round(scholarshipAmount/100, 2)} Euro`" class="text-sm font-medium text-gray-700"></span>
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                <label for="amount_to_be_paid" class="block text-sm font-medium text-gray-700 sm:mt-px sm:py-2"> Amount To Be Paid </label>
                <div class="sm:mt-1 sm:col-span-2">
                    <input type="number" name="calculated_fee" x-bind:value="selectedProgram.fee ? Math.round((programFee - scholarshipAmount), 2) : 0" hidden>
                    <span x-text="selectedProgram.fee ? Math.round((programFee - scholarshipAmount), 2) + ' ALL' : 'No amount to be paid'" class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-green-400"></span>
                    <span x-text="`~ ${Math.round((programFee - scholarshipAmount)/100, 2)} Euro`" class="text-sm font-medium text-gray-700"></span>
                </div>
            </div>

        </div>
    </div>
</x-card>
