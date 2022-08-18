<x-layout title="Applications">
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg"
        x-data="{
            applications: {{  Js::from($applications) }}.data,
            showDeleteApplicationConfirm( id ){
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete('{{ route('admission.destroy')}}', {data: {id}})
                            .then((response) => {
                                this.applications = this.applications.filter( a => a.id != id)
                                Swal.fire(
                                  'Deleted!',
                                  response.data,
                                  'success'
                                )
                            })
                            .catch((error) =>   {
                                Swal.fire(
                                  'Could not delete!',
                                  'Reason: ' + error.response.statusText,
                                  'error'
                                )
                            })
                    }
                  })
            },
            deleteApplication( id ){
                // delete here
            }
        }">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">App.ID</th>
                <th scope="col" class="px-6 py-3">Name - Surname</th>
                <th scope="col" class="px-6 py-3">App. Date</th>
                <th scope="col" class="px-6 py-3">City - Country</th>
                <th scope="col" class="px-6 py-3">Average</th>
                <th scope="col" class="px-6 py-3">Program</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
            </thead>
            <tbody>
            <template x-for="application in applications">
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                @click="() => { window.location.href = '{{ route('application.show') }}/' + application.id }">
                    <td class="px-6 py-1" x-text="application.id"></td>
                    <td class="px-6 py-1" x-text="application.name + ' ' + application.surname"></td>
                    <td class="px-6 py-1" x-text="moment(application.created_at).format('DD.MM.YYYY')"></td>
                    <td class="px-6 py-1" x-text="application.city"></td>
                    <td class="px-6 py-1" x-text="application.average"></td>
                    <td class="px-6 py-1">Program Type</td>
                    <td class="px-6 py-1"><span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800" x-text="application.status"></span></td>
                    <td class="px-6 py-1" @click.stop="showDeleteApplicationConfirm(application.id)">@svg('icons/trash', 'h-5 w-5 text-red-500')</td>
                </tr>
            </template>
            </tbody>
        </table>

        <div class="p-5">
            {{ $applications->links() }}
        </div>
    </div>
</x-layout>