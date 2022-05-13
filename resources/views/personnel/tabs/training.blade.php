<x-card title="Training Information">
    <div x-data="{'isTrainingModalOpen': false}" x-on:keydown.escape="isTrainingModalOpen=false">
        <div class="mb-8">
            <div class="flex md:flex-row items-center mb-2">
                <div class="md:mr-12">
                    <h1 class="text-xl font-bold">Training Info</h1>
                </div>
                <div>
                    <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded"
                            @click="() => isTrainingModalOpen = true">+ Add New Training Info
                    </button>
                </div>
            </div>
            <table class="w-full text-sm text-left text-gray-500 _dark:text-gray-400 border border-2 border-gray-00">
                <thead class="text-xs text-gray-700 text-base bg-gray-100 text-gray-400">
                <tr>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">
                        Type
                    </th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">
                        Topic
                    </th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">
                        Year Completed
                    </th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">
                        Institution
                    </th>
                    <th scope="col" class="pl-3 pr-8 py-2 border border-2 border-gray-00">
                        Country
                    </th>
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
                </tr>
                </tbody>
            </table>

            @include('personnel.tabs.modals.training')
        </div>
    </div>
</x-card>
