<x-layout title="Personnel Management">

    <x-slot:action>
        <div class="py-4 pr-3">
            <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded"
                    x-data
                    @click="$store.modal.open()">+ Add New Personnel
            </button>
        </div>
    </x-slot:action>
    <script>
        function personnelIndexInit() {
            return {
                personnelShowing: {
                    'id' : null,
                    'title' : null,
                    'first_name' : null,
                    'last_name' : null,
                    'father_name' : null,
                    'photo' : null,
                    'birthdate' : null,
                    'birth_place' : null,
                    'birthplace_country_id' : null,
                    'gender' : null,
                    'id_document_type' : null,
                    'id_number' : null,
                    'security_number' : null,
                    'employment_type' : null,
                    'internal_phone' : null,
                    'email' : null,
                    'office_number' : null,
                    'citizenship' : null,
                    'second_citizenship' : null,
                },
                personnelCreating: {

                },
                fetchPersonnel(id) {
                    axios.get( `/personnel/${id}` )
                        .then((res) => {
                            this.personnelShowing = res.data;
                            this.$store.modal.open();
                        })
                        .catch((err, status) => {
                                console.log(err.response.status == 404 ? 'Not found' : '')
                            }
                        )
                }
            };
        }
    </script>
    <div x-data="personnelIndexInit()" x-on:keydown.escape="isModalOpen=false">
        <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
            <table class="w-full text-sm text-left text-gray-50">
                <thead class="text-xs text-gray-100 uppercase bg-gray-500">
                <tr>
                    <th scope="col" class="px-6 py-3">Title</th>
                    <th scope="col" class="px-6 py-3">Name</th>
                    <th scope="col" class="px-6 py-3">E-mail</th>
                    <th scope="col" class="px-6 py-3">Employment Type</th>
                    <th scope="col" class="px-6 py-3">Gender</th>
                    <th scope="col" class="px-6 py-3">Internal Phone</th>
                    <th scope="col" class="px-6 py-3">Office No</th>
                </tr>
                </thead>
                <tbody>
                @foreach($personnel as $p)
                    <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                        @click="fetchPersonnel( {{ $p->id }} )">
                        <td class="px-6 py-1">{{ $p->title }}</td>
                        <td class="px-6 py-1">{{ $p->first_name }} {{ $p->last_name }}</td>
                        <td class="px-6 py-1">{{ $p->email }}</td>
                        <td class="px-6 py-1">{{ $p->employment_type ? 'Full Time' : 'Part Time'}}</td>
                        <td class="px-6 py-1">{{ $p->gender ? 'Male' : 'Female' }}</td>
                        <td class="px-6 py-1">{{ $p->internal_phone }}</td>
                        <td class="px-6 py-1">{{ $p->office_number }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <div
            class="absolute top-14 md:top-0 left-0 justify-center p-4 md:p-10 overflow-y-auto overflow-x-hidden flex justify-center w-full"
            x-show="$store.modal.isOpen">
            <div class="relative p-4 z-10 w-full md:w-3/4" role="dialog" tabindex="-1"
                 x-cloak
                 x-transition>
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                     x-on:click="$store.modal.close()"></div>
                <div class="relative bg-white rounded-lg shadow _dark:bg-gray-700 p-2 md:p-0">
                    <form action="#" method="POST">
                        @csrf
                        <!-- Modal header -->
                        <div class="flex justify-between items-center p-5 rounded-t border-b dark:border-gray-800">
                            <h3 class="text-xl font-bold text-red-900 dark:text-white">
                                Add New Personnel
                            </h3>
                            <button type="button"
                                    class="text-red-900 bg-transparent hover:bg-gray-200 hover:text-red-800 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-toggle="large-modal" x-on:click="$store.modal.close()">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div
                            x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }">
                            <div class="w-full bg-gray-400 p-2 md:p-0">
                                <div class="flex flex-col md:flex-row items-center">
                                    @php
                                        $tabs = [
                                            'general_info' => 'General Info',
                                            'academic_info' => 'Academic Info',
                                            'appointments' => 'Appointments',
                                            'publications_activities' => 'Publications & Activities',
                                            'contact_info' => 'Contact Info',
                                            'documents' => 'Documents',
                                        ]
                                    @endphp
                                    @foreach( $tabs as $key => $label )
                                        <button type="button"
                                                class="md:mx-1 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto"
                                                :class="{ 'bg-white font-bold': tab === '{{ $key }}' }"
                                                @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'">{{ $label }}</button>
                                    @endforeach
                                </div>
                            </div>
                            @foreach(['general_info', 'academic_info', 'appointments', 'publications_activities', 'contact_info', 'documents'] as $key)
                                <div class="mx-auto py-8 px-4" x-show="tab == '{{ $key }}'">
                                    @include("personnel.tabs.{$key}")
                                </div>
                            @endforeach
                        </div>

                        <!-- Modal footer -->
                        <div
                            class="flex flex-col md:flex-row justify-between p-6 space-x-2 rounded-b border-t-2 border-gray-300 dark:border-gray-600">
                            <div class="flex items-center">
                                <div class="mx-3 md:mx-0">
                                    <input type="checkbox" id="auto" name="auto" class="cursor-pointer"><label
                                        for="auto" class="mx-2 font-medium text-gray-900">Auto</label>
                                    <button data-modal-toggle="large-modal" type="button"
                                            class="bg-green-500 hover:bg-green-600 text-white font-medium md:text-lg py-1 px-3 rounded">
                                        Reset
                                    </button>
                                    <label for="auto" class="ml-2 font-medium text-gray-900">after save</label>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center mt-4 md:mt-0">
                                <button data-modal-toggle="large-modal" type="button"
                                        class="text-white bg-red-700 hover:bg-red-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto"
                                        x-on:click="$store.modal.close()">Close without save
                                </button>
                                <button data-modal-toggle="large-modal" type="button"
                                        class="mx-2 text-white bg-indigo-700 hover:bg-indigo-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto my-2 md:my-0">
                                    Save and Close
                                </button>
                                <button data-modal-toggle="large-modal" type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto">
                                    Save All
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</x-layout>
