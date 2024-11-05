@extends('components.admin_layout')
@section('section')
<div class="flex justify-center items-center">
    <section class="container mt-8 px-4">
        <div class="flex justify-center">
            <div class="w-full max-w-md">
                <form action="{{ route('impersonate') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                            User email
                        </label>
                        <input id="email" name="email" type="email" placeholder="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <button  type="submit" class="bg-blue-500 hover:bg-blue-700 w-full text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Impersonate
                    </button>
                </form>
            </div>
        </div>

        @if ($authUrl)
            <div class="mt-6 p-4 border border-gray-300 rounded">
                <h3 class="text-lg font-semibold mb-2">Authentication Required</h3>
                <p>Please click the following link to authenticate:</p>
                <a href="{{ $authUrl }}" class="text-blue-500 hover:underline">{{ $authUrl }}</a>
            </div>
        @endif
        {{-- <div x-data="main()" x-cloak class="flex justify-center mb-4">
            <form action="{{ route('impersonate') }}" method="POST" class="bg-gray-100 w-full max-w-xl shadow-md rounded px-8 pt-6 pb-8 mb-4">
                @csrf
                <label for="combobox" class="block text-sm font-medium text-gray-700">Select user to impersonate</label>
                <div class="sm:flex items-center gap-4">
                    <div class="relative mt-1 w-full">
                        <input type="hidden" name="email" x-bind:value="selectedUser?.email">
                        <input 
                            @click.away="() => searching = false;"
                            @click="startSearch" x-model="search"
                            id="combobox" type="text" autocomplete="off" class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false"
                        >
                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
            
                        <ul x-show="searching" 
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-90" class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                            <template x-for="user in filteredUsers">
                                <li @click="selectUser(user)"  class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 hover:cursor-pointer hover:text-white hover:bg-indigo-600" id="option-0" role="option" tabindex="-1">
                                    <div class="flex items-center">
                                        <span x-bind:class="user.person?.status === 'ongoing' || !user.is_student ? 'inline-block h-2 w-2 flex-shrink-0 rounded-full bg-green-400' : 'inline-block h-2 w-2 flex-shrink-0 rounded-full bg-gray-200'"></span>
                                        <span class="ml-3 truncate" x-text="user.person?.first_name + ' ' + user.person?.last_name + ' ' + (user.is_student ? '(' + (user.is_bachelor ? 'Student Bachelor' : 'Student Master') + ')' : '(Personnel)')"></span>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 max-w-xl text-white font-bold py-2 px-4 mt-2 sm:mt-0.5 rounded focus:outline-none focus:shadow-outline">
                        Impersonate
                    </button>
                </div>
            </form>
    
            <script>
                function main() {
                    return {
                        search: '',
                        searching: false,
                        selectedUser: null,
                        users: {{ Js::from($users) }},
                        startSearch() {
                            this.searching = true;
                            if (this.selectedUser) this.search = '';
                        },
                        selectUser(user) {
                            this.selectedUser = user;
                            this.searching = false;
                            this.search = user.person ? (user.person.first_name + " " + user.person.last_name) : '';
                        },
                        get filteredUsers() {
                            if (this.search == '') return this.users;
                            else if (this.selectedUser !== null && this.search == this.selectedUser.person.first_name) return this.users;
    
                            return this.users.filter(user => {
                                const first_name = user.person ? user.person.first_name.toLowerCase() : '';
                                const last_name = user.person ? user.person.last_name.toLowerCase() : '';
    
                                const search = this.search.toLowerCase();
                                const fullname = first_name + " " + last_name;
                                return fullname.indexOf(search) != -1;
                            });
                        },
                    }
                }
            </script>
        </div> --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-4 gap-2">
            @foreach ($roles as $roleKey => $role)
                <div>
                    @php
                        $personnel = $personnelForRoles[$role] ?? null;
                    @endphp
                    @if ($personnel)
                        <div>
                            <form action="{{ route('impersonate') }}" method="POST" class="bg-gray-100 shadow-md rounded px-8 py-5 mb-4">
                                @csrf
                                <input id="email" name="email" type="hidden" value="{{ $personnel->email }}">
                                <button type="submit" class="bg-amber-500 hover:bg-amber-700 w-full text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    {{ $role }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
            <div class="bg-gray-100 shadow-md rounded mb-4">
                <div class="mx-8 my-5 bg-gray-500 text-center rounded">
                    <a href="{{ route('additionals.index') }}" class="block bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Additionals
                    </a>
                </div>
            </div>
            <div class="bg-gray-100 shadow-md rounded mb-4">
                <div class="mx-8 my-5 bg-gray-500 text-center rounded">
                    <a href="{{ route('user.create') }}" class="block bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Create Personnel User
                    </a>
                </div>
            </div>
        </div>   
    </section>
</div>
@endsection