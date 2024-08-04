<x-card title="Program & Scholarship">
    <div x-data="{
                scholarships: {{ Js::from($scholarships) }},
                studyPrograms: {{ Js::from($studyPrograms) }},
                selectedProgramId: {{ old('study_program_id') ?? 'null' }},
                selectedScholarshipId: {{ old('scholarship_id') ?? 'null' }},
                scholarshipPercent: {{ old('scholarship_percent') ?? 0 }},
                scholarshipAmount: {{ old('scholarship_amount') ?? 0 }},
                scholarshipPercentError: '',
                get selectedProgram() {
                    return Object.values(this.studyPrograms).find(program => program.id == this.selectedProgramId) || {};
                },
                updateScholarshipAmount() {
                    if (this.selectedProgram.fee && this.selectedProgram.fee.fee) {
                        this.scholarshipAmount = (this.scholarshipPercent / 100) * this.selectedProgram.fee.fee;
                    }
                },
                updateScholarshipPercent() {
                    if (this.selectedProgram.fee && this.selectedProgram.fee.fee) {
                        this.scholarshipPercent = (this.scholarshipAmount / this.selectedProgram.fee.fee) * 100;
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
            ">
        <div class="space-y-6 sm:space-y-5">
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:pt-5 px-4">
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

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5 px-4">
                <label for="program_fee" class="block text-sm font-medium text-gray-700 sm:mt-px sm:py-2"> Program Fee </label>
                <div class="sm:mt-2 sm:col-span-2">
                    <input type="number" name="program_fee" x-bind:value="selectedProgram.fee && selectedProgram.fee.fee ? parseFloat(selectedProgram.fee.fee).toFixed(2).replace(/\.00$/, '') : null" hidden>
                    <template x-if="!selectedProgramId">
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-red-400">No program selected</span>
                    </template>
                    <template x-if="selectedProgramId">
                        <span x-text="selectedProgram.fee && selectedProgram.fee.fee ? parseFloat(selectedProgram.fee.fee).toFixed(2).replace(/\.00$/, '') + ' ALL' : 'No fee information available'" class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-1 -mb-10 rounded border border-yellow-300"></span>                    
                    </template>
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5 px-4">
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
            
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5 px-4">
                <label for="scholarship_percent" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Scholarship Percent </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <input type="number" x-model="scholarshipPercent" name="scholarship_percent" id="scholarship_percent" min="0" max="100" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md" :disabled="!selectedProgramId || !selectedScholarshipId">
                    <span x-show="scholarshipPercentError" x-text="scholarshipPercentError" class="text-red-500 text-sm"></span>
                    @error('scholarship_percent')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5 px-4">
                <label for="scholarship_amount" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Scholarship Amount </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                    <input type="number" x-model="scholarshipAmount" name="scholarship_amount" id="scholarship_amount" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md" :disabled="!selectedProgramId || !selectedScholarshipId">
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5 px-4">
                <label for="amount_to_be_paid" class="block text-sm font-medium text-gray-700 sm:mt-px sm:py-2"> Amount To Be Paid </label>
                <div class="sm:mt-1 sm:col-span-2">
                    <input type="number" name="calculated_fee" x-bind:value="selectedProgram.fee ? selectedProgram.fee.fee - scholarshipAmount : 0" hidden>
                    <span x-text="selectedProgram.fee ? selectedProgram.fee.fee - scholarshipAmount + ' ALL' : 'No amount to be paid'" class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-green-400"></span>
                </div>
            </div>

        </div>
    </div>
</x-card>
