<x-card>
<div x-data="{
    active: true,
    activeTab: true,
    appointments: {{ Js::from( old('appointment') ?? $appointments) }},
    addAppointment(){
        if (this.appointments.some(app => app.newAppointment)) {
            return;
        }
        const yesterday = moment().subtract(1, 'day').format('YYYY-MM-DD');
        const oneYearFromToday = moment().add(1, 'year').format('YYYY-MM-DD');
        
        const newAppointment = {
            id: null,
            personnel_id: '',
            role_type: '',
            personnel_role_id: '',
            school_unit_id: '',
            appointment_type: '',
            is_main: '',
            start_date: yesterday,
            end_date: oneYearFromToday,
            newAppointment: true,
        }
        this.appointments.push(newAppointment);
    },
    removeAppointment(app){
        let position = this.appointments.indexOf(app);
        this.appointments.splice(position, 1);
    },
    init(){
        this.appointments.forEach(app => {
            // Format start_date and end_date using moment
            app.start_date = moment(app.start_date).format('YYYY-MM-DD');
            app.end_date = moment(app.end_date).format('YYYY-MM-DD');
        });
        console.log(this.nonActiveAppointments);
    },
    get nonActiveAppointments(){
        return this.appointments.filter( a => !a.is_active )
    },
}"
x-init="init()">
    <div class="px-4 py-2 sm:flex sm:items-center border-b border-gray-200">
        <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Appointments</h1>
            <p class="mb-1 text-sm text-gray-700">Here you can add an update personnel appointments.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button type="button" @click="addAppointment()" class="rounded bg-lime-500 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-lime-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-500">Add appointment</button>
        </div>
    </div>
    <div class="p-4 flex flex-col gap-4">
        <template x-for="(app, index) in appointments">
            <div x-bind:class="(app.newAppointment || !app.id) ? 'bg-cyan-100' : 'bg-yellow-50'" class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                @include('personnel.tabs.modals.appointment')
            </div>
        </template>

        <div x-show="appointments.length === 0" class="rounded-md bg-yellow-50 p-4 mt-4">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                @svg('icons/exclamation', 'h-5 w-5 text-yellow-400')
              </div>
              <div class="ml-3">
                <span class="text-sm font-medium text-yellow-800">No appointments added!</span>
                <span class="block sm:inline text-sm text-yellow-700">Please add at least one appointment.</span>
              </div>
            </div>
        </div>
    </div>
</div>
</x-card>
