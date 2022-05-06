<div  x-data="{'isAppointmentModalOpen': false}" x-on:keydown.escape="isAppointmentModalOpen=false">
    <div class="relative overflow-x-auto">
        <div class="mb-8">
            <div class="flex md:flex-row items-center mb-2">
                <div class="md:mr-8">
                    <h1 class="text-xl font-bold">Appointments</h1>
                </div>
                <div>
                    <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded" @click="() => isAppointmentModalOpen = true">+ Add New Appointment</button>
                </div>
            </div>

            <table class="w-full text-sm text-left text-gray-500 _dark:text-gray-400 border border-2 border-gray-00">
                <thead class="text-xs text-gray-700 text-base bg-gray-100 text-gray-400">
                <tr>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Role Type</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Position</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Unit</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Appointment Type</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Is Main?</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Start Date</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">End Date</th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">Remaining</th>
                </tr>
                </thead>
                <tbody class="h-28">
                <tr class="bg-white border-b _dark:bg-gray-800 _dark:border-gray-700">
                    <td class="pl-3 pr-8 py-4">
                        Sliver
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        Sliver
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        Laptop
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        $2999
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        Sliver
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        Sliver
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        Laptop
                    </td>
                    <td class="pl-3 pr-8 py-4">
                        $2999
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="py-8"></div>
        <div class="py-8"></div>
        <div class="py-8"></div>
        <div class="py-8"></div>
        <div class="py-8"></div>

        {{-- Modal Content --}}
        @include('personnel.tabs.modals.appointment')
    </div>
</div>
