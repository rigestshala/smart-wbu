<x-layout>
<div class="bg-white shadow overflow-hidden sm:rounded-lg pb-6"
    x-data="{
        scholarships: {{ Js::from($scholarships) }},
        programFee: {{ Js::from($student->program_fee) }},
        selectedScholarshipId: {{ old('scholarship_id') ?? 'null' }},
        scholarshipPercent: {{ old('scholarship_percent') ?? $student->currentYearFee?->scholarship_percent ?? 0 }},
        scholarshipAmount: {{ old('scholarship_amount') ?? $student->currentYearFee?->scholarship_amount ?? 0 }},
        scholarshipPercentError: '',
        updateScholarshipAmount() {
            this.scholarshipAmount = (this.scholarshipPercent / 100) * this.programFee;
        },
        updateScholarshipPercent() {
            this.scholarshipPercent = (this.scholarshipAmount / this.programFee) * 100;
        },
        validateScholarshipPercent() {
            if (this.scholarshipPercent < 0 || this.scholarshipPercent > 100) {
                this.scholarshipPercentError = 'Scholarship percent must be between 0 and 100.';
            } else {
                this.scholarshipPercentError = '';
            }
        }
    }" 
    x-init="
        $watch('scholarshipPercent', () => { 
            validateScholarshipPercent();
            if (!scholarshipPercentError) updateScholarshipAmount();
        });
        $watch('scholarshipAmount', () => updateScholarshipPercent());
    ">
    <div class="px-4 py-5 sm:px-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Edit scholarship</h3>
      <p class="mt-1 max-w-2xl text-sm text-gray-500">Student: <strong>{{ $student->full_name }}</strong></p>
      <span x-text="selectedScholarshipId"></span>
    </div>
    <form action="{{ route('finance.scholarshipPercent.update', $student) }}" method="POST">
        @csrf
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Program</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $student->studyProgram->name }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Program fee</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $student->program_fee }} {{ $currency }}</dd>
                </div>
                @if ($student->courses->isNotEmpty())
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Scholarship</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $student->scholarship?->name }}</dd>
                    </div>
                @else
                    <div class="py-4 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500 pt-3">Scholarship</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <div>
                                <select name="scholarship_id" class="mt-1 block w-full sm:w-1/2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    <option value="{{ null }}">Select scholarship</option>
                                    @foreach ($scholarships as $scholarship)
                                        <option value="{{ $scholarship->id }}" @selected($scholarship->id === $student->scholarship_id)>{{ $scholarship->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('scholarship_id')
                                <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                            @enderror
                        </dd>
                    </div>
                @endif
                <div class="py-4 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500 pt-3">Scholarship percent</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div>
                        <input type="number" @focus="(e) => {if(e.target.value == 0) e.target.value = ''}" @keyup.debounce.300ms="(e) => scholarshipPercent = e.target.value" x-bind:value="Math.round(scholarshipPercent, 2)" name="scholarship_percent" min="0" max="100" autocomplete="off" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 sm:text-sm border-gray-300 rounded-md" placeholder="scholarship percent">
                        <span x-show="scholarshipPercentError" x-text="scholarshipPercentError" class="text-red-500 text-sm"></span>
                        @error('scholarship_percent')
                            <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                        @enderror
                    </div>
                </dd>
                </div>
                <div class="py-4 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500 pt-3">Scholarship amount</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div>
                        <input type="number" @focus="(e) => {if(e.target.value == 0) e.target.value = ''}" @keyup.debounce.300ms="(e) => scholarshipAmount = e.target.value" x-bind:value="Math.round(scholarshipAmount, 2)" name="scholarship_amount" autocomplete="off" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 sm:text-sm border-gray-300 rounded-md" placeholder="scholarship percent">
                    </div>
                    @error('scholarship_amount')
                        <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                    @enderror
                </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Amount to be paid</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <span x-text="programFee - scholarshipAmount"></span> {{ $currency }}
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:px-6">
                    <button type="submit" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Save changes</button>
                </div>
            </dl>
        </div>
    </form>
</div>  
</x-layout>