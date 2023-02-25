<x-layout>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">Edit {{ $course->code }} ({{ $course->name }})</h1>
          {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none mr-2">
            <div class="flex items-center space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
                <a href="{{ route('course.appointment') }}" class="text-blue-500 text-base font-semibold hover:text-blue-600 hover:underline">
                    Go Back
                </a>
            </div>
        </div>
      </div>
    <div class="bg-gray-200 shadow px-4 py-5 sm:rounded-lg sm:p-6 mt-3">
        <form action="{{ route('course.appointment.update', $course->id) }}" method="POST" class="space-y-2">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-4">
                <div x-data="setupLecturers()" x-cloak>
                    <div class="mt-1 relative">
                        <input type="hidden" name="lecturer_id" x-bind:value="$store.selectedLecturer?.id">
                        <input 
                            @click.away="() => searching = false;"
                            @click="startSearch"
                            x-model="search" id="combobox" type="text" placeholder="Select Lecturer"
                            autocomplete="off"
                            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                        </button>
                
                        <ul x-show="searching" 
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-90"
                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-56 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                            <template x-if="!filteredLecturers.length">
                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No lecturers found!</li>
                            </template>
                            <template x-for="lecturer in filteredLecturers">
                                <li @click="selectLecturer(lecturer)" 
                                    x-bind:class="$store.selectedLecturer?.id == lecturer.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                                    id="listbox-option-0" role="option">
                                    <div class="flex items-center">
                                        <span class="bg-green-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                                        <span x-bind:class="$store.selectedLecturer?.id == lecturer.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="lecturer.first_name+' '+lecturer.last_name"></span>
                                    </div>
                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="$store.selectedLecturer?.id == lecturer.id">
                                        @svg('icons/check-solid', 'h5 w-5')
                                    </span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <div x-data="setupAssistants()" x-cloak>
                    <div class="mt-1 relative">
                        <input type="hidden" name="assistant_id" x-bind:value="selectedAssistant?.id">
                        <input 
                            @click.away="() => searching = false;"
                            @click="startSearch"
                            autocomplete="off"
                            x-model="search" id="combobox" type="text" placeholder="Select Assistant"
                            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                        </button>
                
                        <ul x-show="searching" 
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-90"
                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-56 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                            <template x-if="!filteredAssistants.length">
                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No assistants found!</li>
                            </template>
                            <template x-if="search===''">
                                <li @click="selectedAssistant = null; search='No Assistant'; searching=false;" class="hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9" id="listbox-option-0" role="option">
                                    <div class="flex items-center">
                                        <span class="bg-gray-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                                        <span class="font-normal ml-3 block truncate">No Assistant</span>
                                    </div>
                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="selectedAssistant?.id == assistant.id">
                                        @svg('icons/check-solid', 'h5 w-5')
                                    </span>
                                </li>
                            </template>
                            <template x-for="assistant in filteredAssistants">
                                <li @click="selectAssistant(assistant)" 
                                    x-bind:class="selectedAssistant?.id == assistant.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                                    id="listbox-option-0" role="option">
                                    <div class="flex items-center">
                                        <span class="bg-green-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                                        <span x-bind:class="selectedAssistant?.id == assistant.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="assistant.first_name+' '+assistant.last_name"></span>
                                    </div>
                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="selectedAssistant?.id == assistant.id">
                                        @svg('icons/check-solid', 'h5 w-5')
                                    </span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
                
            </div>
            <div class="pt-3">
                {{-- <span x-text="JSON.stringify($store.canSubmit())"></span> --}}
                {{-- <button type="submit" x-bind:disabled="!$store.canSubmit()"
                    x-bind:class="$store.canSubmit() ? 
                        'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400': 
                        'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-400 hover:cursor-not-allowed'
                        ">
                    Add Appointment
                </button> --}}
                <button type="submit" class="w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400">
                    Update Course Appointment
                </button>
            </div>
        </form>
    </div>

    @section('scripts')
    <script>
        String.prototype.normalAndLowerCase = function(){
            return this.toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
        }
        document.addEventListener('alpine:init', () => {
            Alpine.store('selectedLecturer', new Object())
            Alpine.store('canSubmit', () => {
                return Alpine.store('selectedCourse')?.id && Alpine.store('selectedLecturer')?.id;
            })
        })

        function setupLecturers(){
            return { 
                search: '',
                error:'',
                searching: false,
                lecturers: {{ Js::from($lecturers) }},
                oldLecturer: {{ Js::from($course->lecturer) }},
                oldAssistant: {{ Js::from($course->assistant) }},
                init(){
                    this.selectLecturer(this.oldLecturer);
                },
                get filteredLecturers(){
                    if(this.search == '') return this.lecturers;
                    else if(this.$store.selectedLecturer !== null && this.search == this.selectLecturer.first_name && this.search == this.selectLecturer.last_name ) return this.lecturers;
        
                    return this.lecturers.filter(l => {
                        first_name = l.first_name.normalAndLowerCase()
                        last_name = l.last_name.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        fullname = first_name +" "+ last_name
                        return fullname.indexOf(search) != -1
                    })
                },
                selectLecturer(lecturer){
                    this.$store.selectedLecturer = lecturer;
                    this.searching = false;
                    this.search = lecturer.first_name+ " "+lecturer.last_name;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectLecturer) this.search = '';
                }
            }
        }
        function setupAssistants(){
            return { 
                search: '',
                error:'',
                searching: false,
                selectedAssistant: null,
                assistants: {{  Js::from($lecturers) }},
                oldAssistant: {{ Js::from($course->assistant) }},
                init(){
                    if (this.oldAssistant !== null) {
                        this.selectAssistant(this.oldAssistant);
                    }
                },
                get filteredAssistants(){
                    if(this.search == '') return this.assistants;
                    else if(this.selectedAssistant !== null && this.search == this.selectAssistant?.fullname ) return this.assistants;
        
                    return this.assistants.filter(l => {
                        first_name = l.first_name.normalAndLowerCase()
                        last_name = l.last_name.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        fullname = first_name +" "+ last_name
                        return fullname.indexOf(search) != -1
                    })
                },
                selectAssistant(assistant){
                    this.selectedAssistant = assistant;
                    this.searching = false;
                    this.search = assistant?.first_name+ " "+assistant?.last_name;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectAssistant) this.search = '';
                }
            }
        }
      
    </script>
@endsection
</x-layout>