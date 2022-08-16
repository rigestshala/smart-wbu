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
            },
            get hideNotActive(){
                return this.appointment.filter( a => !a.is_active ).length == 0
            }
        }"
        x-init="console.log(appointment)">
        @if (\Request::route()->getName() != 'personnel.create')
            <div class="flex items-bottom justify-start rounded-t-md">
                <a href="#" type="button" 
                    class="rounded-t-md p-2 shrink-0 font-semibold" 
                    :class="{ 'border-x-2 border-t-2 border-gray-200 text-green-500': active === true, 'border-b-2':  active === false }" 
                    @click="active=true">
                    <div class="flex items-center">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div> Active</div>
                    </div> 
                </a>
                <a href="#" type="button" 
                    class="rounded-t-md p-2 shrink-0 font-semibold" 
                    :class="{ 'border-x-2 border-t-2': active === false, 'border-b-2':  active === true, 'hidden': hideNotActive}" 
                    @click="active=false">
                    <div class="flex items-center space-x-1">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>Not Active</div>
                    </div> 
                </a>
                <div class="w-full border-b-2"></div>
            </div>
        @endif

        <template x-for="(app, index) in appointment">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50"
                :class="{'hidden': active ? !app.is_active : app.is_active}">
                @include('personnel.tabs.modals.appointment')
            </div>
        </template>

        <template x-if="active === true">
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
                @click="addAppointment()">
                <div class="space-y-1 text-center">
                    @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                    <div class="flex text-sm text-gray-600">
                        Add Appointment
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-card>
