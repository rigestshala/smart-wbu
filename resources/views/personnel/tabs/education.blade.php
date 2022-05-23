<x-card title="Education">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            education: {{ Js::from( $personnel->education ) }},
            addEducation(){
                this.education.push(
                    {
                        id: null,
                        degree: '',
                        is_ongoing: false,
                        year_completed: '',
                        university: '',
                        faculty: '',
                        department: '',
                        program: '',
                        country_id: null,
                    }
                );
            },
            removeEducation(edu){

                let position = this.education.indexOf(edu);
                this.education.splice(position, 1);
            }
        }"
    >

        <template x-for="(edu, index) in education">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('personnel.tabs.modals.education')
            </div>
        </template>

        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
             @click="addEducation()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                <div class="flex text-sm text-gray-600">
                   Add Education
                </div>
            </div>
        </div>
    </div>

</x-card>
