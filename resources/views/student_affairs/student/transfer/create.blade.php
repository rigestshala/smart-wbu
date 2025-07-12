<x-layout>
    <form action="{{ route('student.transfer.save', $student) }}" method="POST">
        @csrf
        <div class="sm:flex sm:items-center lg:w-4/5">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">
                    <a href="{{ route('student.show', $student->id) }}" class="text-blue-500 hover:text-blue-600 hover:underline">{{ $student->fullname }}</a> 
                    - Transfer Information
                </h1>
                <p class="mb-1.5 mt-0.5 text-sm text-gray-700">Here you can add transfer courses for the student.</p>
            </div>
            <div class="mb-2 sm:mt-0 sm:ml-16 sm:flex-none pr-3">
                <button type="submit" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Save all</button>
            </div>
        </div>
        @if ($errors->any())
        <div class="bg-red-100">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="flex flex-col lg:flex-row">
            <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'transfer_info' }" x-cloak class="flex flex-col-reverse lg:flex-row w-full gap-2">
                <div class="table-container w-full lg:w-4/5">
                    @foreach(['transfer_info', 'transfer_courses'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
                            @include("student_affairs.student.transfer.tabs.{$key}")
                        </div>
                    @endforeach
                </div>
                <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                    @include('student_affairs.student.transfer.components.right-sidebar')
                </div>
            </div>
        </div>
    </form>
</x-layout>
