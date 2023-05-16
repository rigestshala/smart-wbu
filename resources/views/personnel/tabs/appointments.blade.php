<x-card>
<div x-data="{
    active: true,
    activeTab: true,
    appointments: {{ Js::from($appointments) }},
    addAppointment(){
        if (this.appointments.some(app => app.newAppointment)) {
            return;
        }
        this.appointments.unshift(
            {
                id: null,
                role_type: '',
                position: '',
                unit: '',
                appointment_type: '',
                is_main: '',
                start_date: moment().format('YYYY-MM-DD'),
                end_date: moment().format('YYYY-MM-DD'),
                is_active: true,
                newAppointment: true,
            }
        );
    },
    removeAppointment(app){
        let position = this.appointments.indexOf(app);
        this.appointments.splice(position, 1);
    },
    get activeAppointments(){
        return this.appointments.filter( a => a.is_active ).map(a => ({
            ...a,
            start_date: moment(a.start_date).add(1, 'day').format('YYYY-MM-DD'),
            end_date: moment(a.end_date).add(1, 'day').format('YYYY-MM-DD'),
        }))
    },
    get nonActiveAppointments(){
        return this.appointments.filter( a => !a.is_active )
    },
}"
x-init="console.log(activeAppointments)">
    <div class="px-4 py-2 sm:flex sm:items-center border-b border-gray-200">
        <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Appointments</h1>
            <p class="mb-1 text-sm text-gray-700">Here you can add an update personnel appointments.</p>
        </div>
        <template x-if="activeTab">
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <button type="button" @click="addAppointment()" class="rounded bg-lime-500 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-lime-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-500">Add appointment</button>
            </div>
        </template>
    </div>
    <div class="p-4 flex flex-col gap-4">
        @if (\Request::route()->getName() != 'personnel.create')
            <div x-show="nonActiveAppointments.length > 0">
                <div class="sm:hidden">
                    <label for="tabs" class="sr-only">Select a tab</label>
                    <!-- Use an "onChange" listener to redirect the user to the selected tab URL. -->
                    <select id="tabs" @onChange="activeTab" name="tabs" class="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                        <option value="true">Active</option>
                        <option value="false">Not Active</option>
                    </select>
                    </div>
                    <div class="hidden sm:block">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-4" aria-label="Tabs">
                            <label @click="activeTab = true"  :class="{ 'border-indigo-500 text-indigo-600 hover:border-indigo-600 hover:text-indigo-700': activeTab }" 
                                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 hover:cursor-pointer whitespace-nowrap border-b-2 pb-2 px-1 text-sm font-medium">
                                Active
                            </label>
                            <label @click="activeTab = false" :class="{ 'border-indigo-500 text-indigo-600 hover:border-indigo-600 hover:text-indigo-700': !activeTab }"
                                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 hover:cursor-pointer whitespace-nowrap border-b-2 pb-2 px-1 text-sm font-medium">
                                Not Active
                            </label>
                        </nav>
                    </div>
                </div>
            </div>
        @endif

        <div x-show="activeTab">
            <template x-for="(app, index) in activeAppointments">
                <div x-bind:class="app.newAppointment ? 'bg-cyan-100' : 'bg-yellow-50'" class="mt-1 mb-4 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                    @include('personnel.tabs.modals.appointment')
                </div>
            </template>
        </div>

        <div x-show="!activeTab">
            <template x-for="(app, index) in nonActiveAppointments">
                <div class="mt-1 mb-4 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-200">
                    @include('personnel.tabs.modals.appointment')
                </div>
            </template>
        </div>

        <div x-show="activeAppointments.length === 0 && activeTab" class="rounded-md bg-yellow-50 p-4 mt-4">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                @svg('icons/exclamation', 'h-5 w-5 text-yellow-400')
              </div>
              <div class="ml-3">
                <span class="text-sm font-medium text-yellow-800">No active appointment added!</span>
                <span class="block sm:inline text-sm text-yellow-700">Please add an appointment for {{ $personnel->fullname }}.</span>
              </div>
            </div>
        </div>
    </div>
</div>
</x-card>
