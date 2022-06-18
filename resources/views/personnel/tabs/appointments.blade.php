<x-card title="Appointments">
    <div class="p-4 flex flex-col gap-4" 
    x-data="{
        active: true,
        appointment: {{ Js::from($personnel->appointments) }},
        addAppointment(){
            this.appointment.push(
                {
                    id: null,
                    role_type: '',
                    position: '',
                    unit: '',
                    appointment_type: '',
                    is_main: '',
                    start_date: '',
                    end_date: '',
                    is_active: true,
                }
            );
        },
        removeAppointment(app){

            let position = this.appointment.indexOf(app);
            this.appointment.splice(position, 1);
        }
    }"
    x-init="console.log(appointment)">
    <div class="flex items-center px-4 pt-4">
        <a href="#" type="button" class="rounded px-2 py-1 bg-blue-500 text-gray-50 mr-2" @click="active=true">Active</a>
        <a href="#" type="button" class="rounded px-2 py-1 bg-gray-500 text-gray-50" @click="active=!active">Not Active</a>
    </div>

    
    <template x-if="active === true">
        <template x-for="(app, index) in appointment.filter( (a) => a.is_active )">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('personnel.tabs.modals.appointment')
            </div>
        </template>
    </template>

        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
            @click="addAppointment()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                <div class="flex text-sm text-gray-600">
                Add Appointment
                </div>
            </div>
        </div>
    </div>

</x-card>
