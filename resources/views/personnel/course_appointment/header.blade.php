@if ($errors->any())
    <div x-data="{
        open:{{ $errors->any() }},
        errors: {{ Js::from($errors->all()) }}
        }" x-cloak>
        <div x-show="open" class="rounded-lg bg-red-200 p-4 mb-2">
            <div class="flex">
                <div class="flex-shrink-0">
                    <button @click="open=false">
                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">There were {{ $errors->count() }} errors with your submission</h3>
                    <div class="mt-2 text-sm text-red-700">
                    <ul role="list" class="list-disc pl-5 space-y-1">
                        <template x-for="error in errors">
                            <li x-text="error"></li>
                        </template>
                    </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
<div x-data="{
    init(){setTimeout(() => $store.loading = false, 100)},
    loading: false,
    createAppointment() {
        this.loading = true,
        axios.post('{{ route('course.appointment.store') }}', {
            lecturer_id: this.$store.selectedLecturer?.id,
            assistant_id: this.$store.selectedAssistant?.id,
            course_version_id: this.$store.selectedCourseVersionId,
            course_comment: this.$store.courseComment
        }).then(res => {
            this.loading = false;

            this.$store.selected = new Object()
            this.$store.selectedLecturer = new Object()
            this.$store.selectedAssistant = new Object()
            this.$store.courseComment = ''

            this.$store.courseAppointments = res.data.appointments;
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                customClass: {
                    popup: 'colored-toast'
                },
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#e6ffe6',
                title: 'Added Successfully',
            })
        }).catch(error => {
            this.loading = false,
            Swal.fire(
                'Action Not Completed!',
                'Unhandled error. Contact IT Office.',
                'error'
            )
        });
    }
}">
    <template x-if="$store.loading">
        <div class="bg-gray-200 shadow px-4 py-5 sm:rounded-lg sm:p-6">
            <div class="grid grid-cols-8 gap-2 lg:gap-4 mb-4">
                <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                    <div class="animate-pulse backdrop-blur-xl bg-white/70 col-span-2 py-4 bg-gray-50 shadow rounded-lg"></div>
                </div>
                <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                    <div class="animate-pulse backdrop-blur-xl bg-white/70 col-span-2 py-4 bg-gray-50 shadow rounded-lg"></div>
                </div>
                <div class="col-span-8 sm:col-span-4 lg:col-span-4">
                    <div class="animate-pulse backdrop-blur-xl bg-white/70 col-span-4 py-4 bg-gray-50 shadow rounded-lg"></div>
                </div>
            </div>
            <div class="grid grid-cols-8 gap-2 lg:gap-4">
                <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                    <div class="animate-pulse backdrop-blur-xl bg-white/70 col-span-2 py-4 bg-gray-50 shadow rounded-lg"></div>
                </div>
                <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                    <div class="animate-pulse backdrop-blur-xl bg-white/70 col-span-2 py-4 bg-gray-50 shadow rounded-lg"></div>
                </div>
                <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                    <button class="animate-pulse backdrop-blur-xl bg-gray/30 w-full py-4 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-400"></button>
                </div>
            </div>
        </div>
    </template>

    <template x-if="!$store.loading">
        <div class="bg-gray-200 shadow-lg px-4 py-5 sm:rounded-lg sm:p-6">
            <div class="md:col-span-2">
                <form action="{{ route('course.appointment.store') }}" method="POST" class="space-y-2">
                    @csrf
                    
                    <div x-data="{
                            init(){
                                this.$watch('selectedCourseDefinition', (courseDefinition) => {
                                    filteredCourseVersions = this.options.courseVersions.filter(c => {
                                        return c.code == courseDefinition?.code && c?.language == courseDefinition?.language
                                    }).reverse();

                                    this.selectedCourseVersionId = filteredCourseVersions.find(cv => cv.start_year === courseDefinition.start_year && cv.language && courseDefinition.language)?.id
                                    this.filteredCourseVersions = filteredCourseVersions;
                                    this.$store.selectedCourseVersionId = this.selectedCourseVersionId;
                                })
                                this.$watch('selectedCourseVersion', (ver) => {
                                    this.$store.selectedCourseVersionId = ver?.id;
                                })
                            },
                            options: {
                                label: '',
                                placeholder: 'Select Course',
                                no_items: 'No Course found',
                                selectedId: 'selected',
                                courses: {{ Js::from($courses) }},
                                courseVersions: {{ Js::from($courseVersions) }},
                                get items(){
                                    return Object.values(this.courses).map(c => ({label: `${c?.code} - ${c?.language}`, id: c?.id}))
                                },
                            },
                            selectedCourseVersionId: null,
                            courseComment: null,
                            get selectedCourseDefinition(){
                                const storeName = this.options.selectedId
                                return this.options.courses.find(c => c?.id == Alpine.store( storeName )?.id)
                            },
                            get selectedCourseVersion(){
                                return this.options.courseVersions.find(c => c?.id == this.selectedCourseVersionId)
                            },
                            filteredCourseVersions: []
                        }" x-cloak>
                        <div class="grid grid-cols-8 gap-2 lg:gap-4">
                            <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                                <div>
                                    <div>
                                        <div>
                                            @include('personnel.course_appointment.search_field')
                                        </div>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                                {{-- <span x-text="JSON.stringify(selectedCourseVersion?.id)"></span> --}}
                                    <select id="course_version" name="course_version_id" autocomplete="off" class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        x-model="selectedCourseVersionId">
                                        <template x-if="!selectedCourseDefinition">
                                            <option selected>No course selected yet</option>
                                        </template>
                                        <template x-for="courseVersion in filteredCourseVersions">
                                            <option x-bind:value="courseVersion.id" x-text="courseVersion.start_year"></option>
                                        </template>
                                    </select>
                            </div>

                            <div class="col-span-8 sm:col-span-8 lg:col-span-2 mb-2">
                                <input  type="text" disabled name="course_name" x-bind:value="selectedCourseVersion?.name" 
                                        x-bind:placeholder="options.selected ? 'Course Name' : 'No course selected yet'" id="course_name" autocomplete="off" 
                                        x-bind:class="selectedCourseVersion ? 'focus:ring-indigo-500 focus:border-indigo-500 hover:cursor-not-allowed block w-full shadow-sm sm:text-sm border-gray-300 rounded-md' : 
                                        'focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md'">
                            </div>
                            <div class="col-span-8 sm:col-span-8 lg:col-span-2 mb-2">
                                <input type="text" x-model="$store.courseComment" name="course_comment" placeholder='Course comment ex: "girls"' id="course_comment" 
                                        autocomplete="off" class="focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="grid grid-cols-8 gap-2 sm:gap-4">
                            <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                                <div x-data="{
                                    options: {
                                        label: '',
                                        placeholder: 'Select Lecturer',
                                        lecturers: {{ Js::from($lecturers) }},
                                        selectedId: 'selectedLecturer',
                                        get items(){
                                            return Object.values(this.lecturers).map(l => ({label: `${l.first_name} ${l.last_name}`, id: l.id}))
                                        }
                                    }
                                }">
                                    <div>
                                        @include('personnel.course_appointment.search_field')
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                                <div x-data="{
                                    options: {
                                        label: '',
                                        placeholder: 'Select Assistant',
                                        lecturers: {{ Js::from($lecturers) }},
                                        selectedId: 'selectedAssistant',
                                        get items(){
                                            return Object.values(this.lecturers).map(l => ({label: `${l.first_name} ${l.last_name}`, id: l.id}))
                                        }
                                    }
                                }">
                                    <div>
                                        @include('personnel.course_appointment.search_field')
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-8 sm:col-span-8 lg:col-span-2">
                                <template x-if="!loading">
                                    <button type="button" @click="createAppointment" x-bind:disabled="!$store.canSubmit()"
                                        x-bind:class="$store.canSubmit() ? 
                                            'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400 select-none': 
                                            'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-400 hover:cursor-not-allowed'
                                            ">
                                        Add Appointment
                                    </button>
                                </template>
                                <template x-if="loading">
                                    <button type="button" class="w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500" disabled>
                                        <div class="flex items-center justify-center">
                                            <svg aria-hidden="true" class="w-5 h-5 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                                                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                                            </svg>
                                            <span class="select-none">Processing...</span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('options.selected', new Object())
            Alpine.store('selected', new Object())
            Alpine.store('selectedCourseVersionId', new Object())
            Alpine.store('selectedAssistant', new Object())
            Alpine.store('courseAppointments', {{ Js::from($courseAppointments) }})
            Alpine.store('selectedLecturer', new Object())
            Alpine.store('loading', true)
            Alpine.store('courseComment', '')


            Alpine.store('canSubmit', () => {
                return Alpine.store('selected')?.id && Alpine.store('selectedLecturer')?.id;
            })
        })
    </script>
@endpush
